<?php
// app/Models/Purchase.php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use Exception;

class Purchase extends Model
{
    protected string $table = 'purchases';

    public function allWithSupplier(): array
    {
        return $this->fetchAll("
            SELECT p.*, s.name AS supplier_name, u.name AS user_name,
                   (SELECT COUNT(*) FROM `purchase_items` pi WHERE pi.purchase_id = p.id) AS item_count
            FROM `purchases` p
            JOIN `suppliers` s ON s.id = p.supplier_id
            JOIN `users` u ON u.id = p.user_id
            ORDER BY p.id DESC
        ");
    }

    public function findWithItems(int $id): ?array
    {
        $purchase = $this->fetch("
            SELECT p.*, s.name AS supplier_name, s.contact_person, s.phone AS supplier_phone, u.name AS user_name
            FROM `purchases` p
            JOIN `suppliers` s ON s.id = p.supplier_id
            JOIN `users` u ON u.id = p.user_id
            WHERE p.id = :id LIMIT 1
        ", ['id' => $id]);

        if ($purchase) {
            $purchase['items'] = $this->fetchItems($id);
        }

        return $purchase;
    }

    private function fetchItems(int $purchaseId): array
    {
        return $this->fetchAll("
            SELECT pi.*,
                   CASE
                       WHEN pi.item_type = 'ingredient' THEN i.name
                       ELSE prd.name
                   END AS item_name,
                   CASE
                       WHEN pi.item_type = 'ingredient' THEN i.unit
                       ELSE 'pcs'
                   END AS item_unit
            FROM `purchase_items` pi
            LEFT JOIN `ingredients` i ON i.id = pi.ingredient_id
            LEFT JOIN `products` prd ON prd.id = pi.product_id
            WHERE pi.purchase_id = :id
        ", ['id' => $purchaseId]);
    }

    public function receivePurchase(int $purchaseId, int $userId): bool
    {
        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            // Lock purchase header first to prevent concurrent double-receive
            $poStmt = $db->prepare("SELECT * FROM `purchases` WHERE `id` = :id FOR UPDATE");
            $poStmt->execute(['id' => $purchaseId]);
            $purchase = $poStmt->fetch();

            if (!$purchase) {
                throw new Exception("Dokumen pembelian tidak ditemukan.");
            }

            if ($purchase['status'] === 'received') {
                throw new Exception("Pembelian ini sudah pernah diterima sebelumnya.");
            }

            if ($purchase['status'] === 'cancelled') {
                throw new Exception("Pembelian yang dibatalkan tidak dapat diterima.");
            }

            $items = $this->fetchItems($purchaseId);
            $movementModel = new StockMovement();

            foreach ($items as $item) {
                $qty = (float)$item['quantity'];
                $price = (float)$item['unit_price'];

                if ($item['item_type'] === 'ingredient') {
                    $ingrId = (int)$item['ingredient_id'];

                    $stmt = $db->prepare("SELECT * FROM `ingredients` WHERE `id` = :id FOR UPDATE");
                    $stmt->execute(['id' => $ingrId]);
                    $ingredient = $stmt->fetch();

                    if (!$ingredient) {
                        throw new Exception("Bahan baku ID {$ingrId} tidak ditemukan.");
                    }

                    $beforeStock = (float)$ingredient['stock_balance'];
                    $afterStock = $beforeStock + $qty;
                    $oldCost = (float)$ingredient['unit_cost'];

                    $newUnitCost = $afterStock > 0
                        ? (($beforeStock * $oldCost) + ($qty * $price)) / $afterStock
                        : $price;

                    $upStmt = $db->prepare("
                        UPDATE `ingredients`
                        SET `stock_balance` = :after_stock, `unit_cost` = :unit_cost
                        WHERE `id` = :id
                    ");
                    $upStmt->execute([
                        'after_stock' => $afterStock,
                        'unit_cost' => round($newUnitCost, 2),
                        'id' => $ingrId,
                    ]);

                    $movementModel->record(
                        'ingredient',
                        $ingrId,
                        null,
                        'purchase',
                        'purchase',
                        $purchaseId,
                        $qty,
                        $beforeStock,
                        $afterStock,
                        $userId,
                        "Penerimaan Pembelian {$purchase['purchase_number']}"
                    );
                } else {
                    $prodId = (int)$item['product_id'];

                    $stmt = $db->prepare("SELECT * FROM `products` WHERE `id` = :id FOR UPDATE");
                    $stmt->execute(['id' => $prodId]);
                    $product = $stmt->fetch();

                    if (!$product) {
                        throw new Exception("Produk ID {$prodId} tidak ditemukan.");
                    }

                    $beforeStock = (float)$product['packaged_stock'];
                    $afterStock = $beforeStock + $qty;
                    $oldCost = (float)$product['packaged_unit_cost'];

                    $newCost = $afterStock > 0
                        ? (($beforeStock * $oldCost) + ($qty * $price)) / $afterStock
                        : $price;

                    $upStmt = $db->prepare("
                        UPDATE `products`
                        SET `packaged_stock` = :after_stock, `packaged_unit_cost` = :unit_cost
                        WHERE `id` = :id
                    ");
                    $upStmt->execute([
                        'after_stock' => $afterStock,
                        'unit_cost' => round($newCost, 2),
                        'id' => $prodId,
                    ]);

                    $movementModel->record(
                        'packaged',
                        null,
                        $prodId,
                        'purchase',
                        'purchase',
                        $purchaseId,
                        $qty,
                        $beforeStock,
                        $afterStock,
                        $userId,
                        "Penerimaan Pembelian {$purchase['purchase_number']}"
                    );
                }
            }

            $statusStmt = $db->prepare("
                UPDATE `purchases`
                SET `status` = 'received', `received_date` = NOW()
                WHERE `id` = :id
            ");
            $statusStmt->execute(['id' => $purchaseId]);

            if ($startedTx) {
                $db->commit();
            }

            return true;
        } catch (Exception $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}
