<?php
// app/Services/SaleService.php

namespace App\Services;

use App\Core\Database;
use App\Models\Sale;
use App\Models\Shift;
use App\Models\StockMovement;
use Exception;

class SaleService
{
    public function createSale(array $payload, int $userId): array
    {
        // 1. Validate Cart Items & Inputs before acquiring locks
        $cartItems = $payload['items'] ?? [];
        if (empty($cartItems) || !is_array($cartItems)) {
            throw new Exception("Keranjang belanja tidak boleh kosong.");
        }

        $paymentMethod = $payload['payment_method'] ?? 'cash';
        if (!in_array($paymentMethod, ['cash', 'qris'], true)) {
            throw new Exception("Metode pembayaran tidak valid.");
        }

        if (isset($payload['discount_amount']) && (float)$payload['discount_amount'] < 0) {
            throw new Exception("Diskon tidak boleh bernilai negatif.");
        }

        $amountPaid = (float)($payload['amount_paid'] ?? 0);
        if ($paymentMethod === 'cash' && $amountPaid < 0) {
            throw new Exception("Nominal pembayaran tunai tidak valid.");
        }

        $referenceNo = !empty($payload['reference_no']) ? trim((string)$payload['reference_no']) : null;
        $customerName = !empty($payload['customer_name']) ? trim((string)$payload['customer_name']) : 'Pelanggan Umum';
        $discountAmount = max(0.0, (float)($payload['discount_amount'] ?? 0));
        $notes = $payload['notes'] ?? null;
        $idempotencyKey = !empty($payload['idempotency_key']) ? trim((string)$payload['idempotency_key']) : null;

        // 2. Idempotency fast-path check
        if ($idempotencyKey) {
            $saleModel = new Sale();
            $existing = $saleModel->findByIdempotencyKey($idempotencyKey);
            if ($existing) {
                return $existing;
            }
        }

        // 3. Serialize checkout sequence for safe numbering & atomic shift/stock updates
        $saleId = Database::withAdvisoryLock('sc_doc_sale', function ($db) use (
            $cartItems,
            $paymentMethod,
            $amountPaid,
            $referenceNo,
            $customerName,
            $discountAmount,
            $notes,
            $idempotencyKey,
            $userId
        ) {
            $db->beginTransaction();

            try {
                // Re-check idempotency inside lock in case of concurrent identical submission
                if ($idempotencyKey) {
                    $idemStmt = $db->prepare("SELECT `id` FROM `sales` WHERE `idempotency_key` = :key LIMIT 1");
                    $idemStmt->execute(['key' => $idempotencyKey]);
                    $existingId = $idemStmt->fetchColumn();
                    if ($existingId) {
                        $db->commit();
                        return (int)$existingId;
                    }
                }

                // Lock open shift row so it cannot close concurrently mid-sale
                $shiftStmt = $db->prepare("SELECT * FROM `cash_shifts` WHERE `status` = 'open' ORDER BY `id` DESC LIMIT 1 FOR UPDATE");
                $shiftStmt->execute();
                $activeShift = $shiftStmt->fetch();
                if (!$activeShift) {
                    throw new Exception("Transaksi ditolak: Kasir belum membuka shift kas.");
                }
                $shiftId = (int)$activeShift['id'];

                $totalSubtotal = 0.0;
                $totalHpp = 0.0;
                $processedItems = [];
                $requiredIngredients = [];
                $requiredPackaged = [];

                foreach ($cartItems as $cItem) {
                    $productId = (int)($cItem['product_id'] ?? 0);
                    $variantId = !empty($cItem['variant_id']) ? (int)$cItem['variant_id'] : null;
                    $rawQuantity = $cItem['quantity'] ?? null;

                    if ($productId <= 0 || !is_numeric($rawQuantity) || (int)$rawQuantity <= 0) {
                        throw new Exception("Produk dan kuantitas item harus bernilai positif.");
                    }
                    $quantity = (int)$rawQuantity;

                    $prodStmt = $db->prepare("SELECT * FROM `products` WHERE `id` = :id AND `is_active` = 1 FOR UPDATE");
                    $prodStmt->execute(['id' => $productId]);
                    $product = $prodStmt->fetch();

                    if (!$product) {
                        throw new Exception("Produk dengan ID {$productId} tidak ditemukan atau dinonaktifkan.");
                    }

                    if ((int)$product['is_available'] !== 1) {
                        throw new Exception("Produk '{$product['name']}' sedang tidak tersedia.");
                    }

                    $variantName = null;
                    $unitPrice = (float)$product['base_price'];
                    $unitCostHpp = 0.0;

                    if ($product['product_type'] === 'recipe') {
                        if (!$variantId) {
                            throw new Exception("Pilihan varian menu diperlukan untuk produk '{$product['name']}'.");
                        }

                        $varStmt = $db->prepare("SELECT * FROM `product_variants` WHERE `id` = :id AND `product_id` = :pid AND `is_active` = 1");
                        $varStmt->execute(['id' => $variantId, 'pid' => $productId]);
                        $variant = $varStmt->fetch();

                        if (!$variant) {
                            throw new Exception("Varian yang dipilih untuk produk '{$product['name']}' tidak valid.");
                        }

                        $variantName = $variant['variant_name'];
                        $unitPrice = (float)$variant['price'];

                        $recStmt = $db->prepare("
                            SELECT r.ingredient_id, r.quantity, r.unit, i.name AS ingredient_name, i.stock_balance, i.unit_cost
                            FROM `recipes` r
                            JOIN `ingredients` i ON i.id = r.ingredient_id
                            WHERE r.variant_id = :vid
                        ");
                        $recStmt->execute(['vid' => $variantId]);
                        $recipes = $recStmt->fetchAll();

                        foreach ($recipes as $r) {
                            $ingrId = (int)$r['ingredient_id'];
                            $reqQty = (float)$r['quantity'] * $quantity;
                            $unitCostHpp += ((float)$r['quantity'] * (float)$r['unit_cost']);

                            if (!isset($requiredIngredients[$ingrId])) {
                                $requiredIngredients[$ingrId] = [
                                    'name' => $r['ingredient_name'],
                                    'qty' => 0.0,
                                ];
                            }
                            $requiredIngredients[$ingrId]['qty'] += $reqQty;
                        }
                    } else {
                        $unitCostHpp = (float)$product['packaged_unit_cost'];
                        if (!isset($requiredPackaged[$productId])) {
                            $requiredPackaged[$productId] = [
                                'name' => $product['name'],
                                'qty' => 0.0,
                            ];
                        }
                        $requiredPackaged[$productId]['qty'] += (float)$quantity;
                    }

                    $itemSubtotal = $unitPrice * $quantity;
                    $itemTotalHpp = $unitCostHpp * $quantity;

                    $totalSubtotal += $itemSubtotal;
                    $totalHpp += $itemTotalHpp;

                    $processedItems[] = [
                        'product_id' => $productId,
                        'variant_id' => $variantId,
                        'product_name' => $product['name'],
                        'variant_name' => $variantName,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'subtotal' => $itemSubtotal,
                        'unit_cost_hpp' => round($unitCostHpp, 2),
                        'total_cost_hpp' => round($itemTotalHpp, 2),
                        'notes' => $cItem['notes'] ?? null,
                    ];
                }

                // Lock & verify ingredient stock balances
                $lockedIngredients = [];
                foreach ($requiredIngredients as $ingrId => $req) {
                    $ingStmt = $db->prepare("SELECT * FROM `ingredients` WHERE `id` = :id FOR UPDATE");
                    $ingStmt->execute(['id' => $ingrId]);
                    $ingredient = $ingStmt->fetch();

                    if (!$ingredient) {
                        throw new Exception("Bahan baku '{$req['name']}' tidak ditemukan.");
                    }

                    $currentStock = (float)$ingredient['stock_balance'];
                    if ($currentStock < $req['qty']) {
                        throw new Exception("Stok bahan '{$req['name']}' tidak mencukupi! (Tersedia: {$currentStock} {$ingredient['unit']}, Dibutuhkan: {$req['qty']} {$ingredient['unit']}).");
                    }
                    $lockedIngredients[$ingrId] = $currentStock;
                }

                // Lock & verify packaged product stock balances
                $lockedPackaged = [];
                foreach ($requiredPackaged as $prodId => $req) {
                    $pStmt = $db->prepare("SELECT * FROM `products` WHERE `id` = :id FOR UPDATE");
                    $pStmt->execute(['id' => $prodId]);
                    $prod = $pStmt->fetch();

                    $currentStock = (float)$prod['packaged_stock'];
                    if ($currentStock < $req['qty']) {
                        throw new Exception("Stok produk kemasan '{$req['name']}' tidak mencukupi! (Tersedia: {$currentStock} unit, Dibutuhkan: {$req['qty']} unit).");
                    }
                    $lockedPackaged[$prodId] = $currentStock;
                }

                $discountAmount = min($totalSubtotal, $discountAmount);
                $finalTotal = max(0.0, $totalSubtotal - $discountAmount);

                $changeDue = 0.0;
                if ($paymentMethod === 'cash') {
                    if ($amountPaid < $finalTotal) {
                        throw new Exception("Pembayaran tunai kurang! Tagihan: Rp " . number_format($finalTotal, 0, ',', '.') . ", Uang diterima: Rp " . number_format($amountPaid, 0, ',', '.'));
                    }
                    $changeDue = $amountPaid - $finalTotal;
                } else {
                    $amountPaid = $finalTotal;
                }

                $saleNumber = Database::nextDocumentNumber('sales', 'sale_number', 'TRX-' . date('Ymd') . '-', 4);

                $insSale = $db->prepare("
                    INSERT INTO `sales` (
                        `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`,
                        `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`,
                        `payment_method`, `payment_status`, `notes`, `idempotency_key`
                    ) VALUES (
                        :sale_number, :shift_id, :user_id, :customer_name, :subtotal,
                        :discount_amount, :discount_percent, :total_amount, :total_cost_hpp,
                        :payment_method, 'paid', :notes, :idempotency_key
                    )
                ");
                $insSale->execute([
                    'sale_number' => $saleNumber,
                    'shift_id' => $shiftId,
                    'user_id' => $userId,
                    'customer_name' => $customerName,
                    'subtotal' => $totalSubtotal,
                    'discount_amount' => $discountAmount,
                    'discount_percent' => $totalSubtotal > 0 ? round(($discountAmount / $totalSubtotal) * 100, 2) : 0,
                    'total_amount' => $finalTotal,
                    'total_cost_hpp' => round($totalHpp, 2),
                    'payment_method' => $paymentMethod,
                    'notes' => $notes,
                    'idempotency_key' => $idempotencyKey,
                ]);
                $newSaleId = (int)$db->lastInsertId();

                $insItem = $db->prepare("
                    INSERT INTO `sale_items` (
                        `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`,
                        `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`
                    ) VALUES (
                        :sale_id, :product_id, :variant_id, :product_name, :variant_name,
                        :quantity, :unit_price, :subtotal, :unit_cost_hpp, :total_cost_hpp, :notes
                    )
                ");

                foreach ($processedItems as $pItem) {
                    $insItem->execute([
                        'sale_id' => $newSaleId,
                        'product_id' => $pItem['product_id'],
                        'variant_id' => $pItem['variant_id'],
                        'product_name' => $pItem['product_name'],
                        'variant_name' => $pItem['variant_name'],
                        'quantity' => $pItem['quantity'],
                        'unit_price' => $pItem['unit_price'],
                        'subtotal' => $pItem['subtotal'],
                        'unit_cost_hpp' => $pItem['unit_cost_hpp'],
                        'total_cost_hpp' => $pItem['total_cost_hpp'],
                        'notes' => $pItem['notes'],
                    ]);
                }

                $insPay = $db->prepare("
                    INSERT INTO `payments` (`sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`)
                    VALUES (:sale_id, :payment_method, :amount_paid, :change_due, :reference_no, :verified_by)
                ");
                $insPay->execute([
                    'sale_id' => $newSaleId,
                    'payment_method' => $paymentMethod,
                    'amount_paid' => $amountPaid,
                    'change_due' => $changeDue,
                    'reference_no' => $referenceNo,
                    'verified_by' => $userId,
                ]);

                $movementModel = new StockMovement();
                foreach ($requiredIngredients as $ingrId => $req) {
                    $beforeStock = $lockedIngredients[$ingrId];
                    $afterStock = $beforeStock - $req['qty'];

                    $upIng = $db->prepare("UPDATE `ingredients` SET `stock_balance` = :after WHERE `id` = :id");
                    $upIng->execute(['after' => $afterStock, 'id' => $ingrId]);

                    $movementModel->record(
                        'ingredient',
                        $ingrId,
                        null,
                        'sale',
                        'sale',
                        $newSaleId,
                        -$req['qty'],
                        $beforeStock,
                        $afterStock,
                        $userId,
                        "Penjualan {$saleNumber}"
                    );
                }

                foreach ($requiredPackaged as $prodId => $req) {
                    $beforeStock = $lockedPackaged[$prodId];
                    $afterStock = $beforeStock - $req['qty'];

                    $upProd = $db->prepare("UPDATE `products` SET `packaged_stock` = :after WHERE `id` = :id");
                    $upProd->execute(['after' => $afterStock, 'id' => $prodId]);

                    $movementModel->record(
                        'packaged',
                        null,
                        $prodId,
                        'sale',
                        'sale',
                        $newSaleId,
                        -$req['qty'],
                        $beforeStock,
                        $afterStock,
                        $userId,
                        "Penjualan {$saleNumber}"
                    );
                }

                $shiftModel = new Shift();
                $shiftModel->updateSales($shiftId, $paymentMethod, $finalTotal);

                $db->commit();
                return $newSaleId;
            } catch (Exception $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $e;
            }
        });

        $saleModel = new Sale();
        return $saleModel->findWithDetails((int)$saleId);
    }

    public function voidSale(int $saleId, string $reason, int $userId): bool
    {
        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            // Lock sale row inside transaction to prevent double-void race condition
            $saleStmt = $db->prepare("SELECT * FROM `sales` WHERE `id` = :id FOR UPDATE");
            $saleStmt->execute(['id' => $saleId]);
            $sale = $saleStmt->fetch();

            if (!$sale) {
                throw new Exception("Transaksi penjualan tidak ditemukan.");
            }

            if ($sale['payment_status'] !== 'paid') {
                throw new Exception("Transaksi ini sudah berstatus {$sale['payment_status']}.");
            }

            $itemStmt = $db->prepare("
                SELECT si.*, p.product_type
                FROM `sale_items` si
                JOIN `products` p ON p.id = si.product_id
                WHERE si.sale_id = :id
            ");
            $itemStmt->execute(['id' => $saleId]);
            $items = $itemStmt->fetchAll();

            $movementModel = new StockMovement();

            foreach ($items as $item) {
                $productId = (int)$item['product_id'];
                $variantId = !empty($item['variant_id']) ? (int)$item['variant_id'] : null;
                $quantity = (int)$item['quantity'];

                if ($item['product_type'] === 'recipe' && $variantId) {
                    $recStmt = $db->prepare("SELECT * FROM `recipes` WHERE `variant_id` = :vid");
                    $recStmt->execute(['vid' => $variantId]);
                    $recipes = $recStmt->fetchAll();

                    foreach ($recipes as $r) {
                        $ingrId = (int)$r['ingredient_id'];
                        $returnQty = (float)$r['quantity'] * $quantity;

                        $curStmt = $db->prepare("SELECT `stock_balance` FROM `ingredients` WHERE `id` = :id FOR UPDATE");
                        $curStmt->execute(['id' => $ingrId]);
                        $beforeStock = (float)$curStmt->fetchColumn();
                        $afterStock = $beforeStock + $returnQty;

                        $upStmt = $db->prepare("UPDATE `ingredients` SET `stock_balance` = :after WHERE `id` = :id");
                        $upStmt->execute(['after' => $afterStock, 'id' => $ingrId]);

                        $movementModel->record(
                            'ingredient',
                            $ingrId,
                            null,
                            'void_return',
                            'void',
                            $saleId,
                            $returnQty,
                            $beforeStock,
                            $afterStock,
                            $userId,
                            "Pembatalan Transaksi {$sale['sale_number']}"
                        );
                    }
                } else {
                    $curStmt = $db->prepare("SELECT `packaged_stock` FROM `products` WHERE `id` = :id FOR UPDATE");
                    $curStmt->execute(['id' => $productId]);
                    $beforeStock = (float)$curStmt->fetchColumn();
                    $afterStock = $beforeStock + $quantity;

                    $upStmt = $db->prepare("UPDATE `products` SET `packaged_stock` = :after WHERE `id` = :id");
                    $upStmt->execute(['after' => $afterStock, 'id' => $productId]);

                    $movementModel->record(
                        'packaged',
                        null,
                        $productId,
                        'void_return',
                        'void',
                        $saleId,
                        (float)$quantity,
                        $beforeStock,
                        $afterStock,
                        $userId,
                        "Pembatalan Transaksi {$sale['sale_number']}"
                    );
                }
            }

            $corrStmt = $db->prepare("
                INSERT INTO `sale_corrections` (`sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`)
                VALUES (:sale_id, :reason, :req_by, :app_by, :refund_amount, 'approved')
            ");
            $corrStmt->execute([
                'sale_id' => $saleId,
                'reason' => $reason,
                'req_by' => $userId,
                'app_by' => $userId,
                'refund_amount' => (float)$sale['total_amount'],
            ]);

            $upSale = $db->prepare("UPDATE `sales` SET `payment_status` = 'cancelled' WHERE `id` = :id");
            $upSale->execute(['id' => $saleId]);

            // Lock shift row and update totals safely
            $lockShift = $db->prepare("SELECT `id` FROM `cash_shifts` WHERE `id` = :shift_id FOR UPDATE");
            $lockShift->execute(['shift_id' => (int)$sale['shift_id']]);

            if ($sale['payment_method'] === 'cash') {
                $shiftStmt = $db->prepare("
                    UPDATE `cash_shifts`
                    SET `cash_sales` = GREATEST(0, `cash_sales` - :amount1),
                        `expected_cash` = GREATEST(0, `expected_cash` - :amount2)
                    WHERE `id` = :shift_id
                ");
                $shiftStmt->execute([
                    'amount1' => (float)$sale['total_amount'],
                    'amount2' => (float)$sale['total_amount'],
                    'shift_id' => (int)$sale['shift_id'],
                ]);
            } elseif ($sale['payment_method'] === 'qris') {
                $shiftStmt = $db->prepare("
                    UPDATE `cash_shifts`
                    SET `qris_sales` = GREATEST(0, `qris_sales` - :amount)
                    WHERE `id` = :shift_id
                ");
                $shiftStmt->execute([
                    'amount' => (float)$sale['total_amount'],
                    'shift_id' => (int)$sale['shift_id'],
                ]);
            }

            $db->commit();
            return true;
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}
