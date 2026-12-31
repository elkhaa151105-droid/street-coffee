<?php
// app/Controllers/PurchaseController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Validators\Validator;

class PurchaseController extends Controller
{
    public function index(Request $request): void
    {
        $purchaseModel = new Purchase();
        $purchases = $purchaseModel->allWithSupplier();

        $this->render('purchases.index', [
            'title' => 'Dokumen Pembelian Bahan (PO)',
            'purchases' => $purchases,
        ]);
    }

    public function create(Request $request): void
    {
        $supModel = new Supplier();
        $suppliers = $supModel->allActive();

        $ingModel = new Ingredient();
        $ingredients = $ingModel->allActive();

        $prodModel = new Product();
        $packagedProducts = array_filter($prodModel->allWithCategory(), fn($p) => $p['product_type'] === 'packaged');

        $this->render('purchases.create', [
            'title' => 'Buat Dokumen Pembelian Baru',
            'suppliers' => $suppliers,
            'ingredients' => $ingredients,
            'packagedProducts' => $packagedProducts,
        ]);
    }

    public function store(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|numeric',
            'purchase_date' => 'required',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/purchases/create');
            return;
        }

        $itemTypes = $request->post('item_types') ?? [];
        $itemIds = $request->post('item_ids') ?? [];
        $quantities = $request->post('quantities') ?? [];
        $unitPrices = $request->post('unit_prices') ?? [];

        if (empty($itemIds) || !is_array($itemIds)) {
            $this->flash('error', 'Dokumen pembelian harus berisi minimal 1 item barang.');
            $this->redirect('/purchases/create');
            return;
        }

        $supplierId = (int)$request->post('supplier_id');
        $purchaseDate = (string)$request->post('purchase_date');
        $notes = $request->post('notes');
        $autoReceive = (bool)$request->post('auto_receive');

        $totalAmount = 0.0;
        $itemsToInsert = [];

        foreach ($itemIds as $idx => $idVal) {
            $idVal = (int)$idVal;
            if ($idVal <= 0) {
                continue;
            }

            $type = $itemTypes[$idx] ?? 'ingredient';
            if (!in_array($type, ['ingredient', 'packaged'], true)) {
                $this->flash('error', 'Tipe item pembelian tidak valid.');
                $this->redirect('/purchases/create');
                return;
            }

            $qty = isset($quantities[$idx]) && is_numeric($quantities[$idx]) ? (float)$quantities[$idx] : -1;
            $price = isset($unitPrices[$idx]) && is_numeric($unitPrices[$idx]) ? (float)$unitPrices[$idx] : -1;

            if ($qty <= 0 || $price < 0) {
                $this->flash('error', 'Kuantitas item harus lebih dari 0 dan harga satuan tidak boleh negatif.');
                $this->redirect('/purchases/create');
                return;
            }

            $subtotal = $qty * $price;
            $totalAmount += $subtotal;
            $itemsToInsert[] = [
                'type' => $type,
                'ingredient_id' => $type === 'ingredient' ? $idVal : null,
                'product_id' => $type === 'packaged' ? $idVal : null,
                'qty' => $qty,
                'price' => $price,
                'subtotal' => $subtotal,
            ];
        }

        if (empty($itemsToInsert)) {
            $this->flash('error', 'Tidak ada item barang dengan kuantitas valid.');
            $this->redirect('/purchases/create');
            return;
        }

        try {
            $result = Database::withAdvisoryLock('sc_doc_po', function ($db) use (
                $supplierId,
                $purchaseDate,
                $notes,
                $totalAmount,
                $itemsToInsert
            ) {
                $db->beginTransaction();
                try {
                    $supCheck = $db->prepare("SELECT `id` FROM `suppliers` WHERE `id` = :id AND `is_active` = 1 LIMIT 1");
                    $supCheck->execute(['id' => $supplierId]);
                    if (!$supCheck->fetch()) {
                        throw new \Exception("Pemasok tidak ditemukan atau tidak aktif.");
                    }

                    $poNumber = Database::nextDocumentNumber('purchases', 'purchase_number', 'PO-' . date('Ymd') . '-', 3);

                    $insPo = $db->prepare("
                        INSERT INTO `purchases` (`purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `user_id`)
                        VALUES (:po_num, :sup_id, :p_date, 'draft', :total, :notes, :user_id)
                    ");
                    $insPo->execute([
                        'po_num' => $poNumber,
                        'sup_id' => $supplierId,
                        'p_date' => $purchaseDate,
                        'total' => $totalAmount,
                        'notes' => $notes,
                        'user_id' => Auth::id(),
                    ]);
                    $purchaseId = (int)$db->lastInsertId();

                    $insItem = $db->prepare("
                        INSERT INTO `purchase_items` (`purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`)
                        VALUES (:pid, :itype, :ing_id, :prd_id, :qty, :price, :subtotal)
                    ");

                    foreach ($itemsToInsert as $it) {
                        $insItem->execute([
                            'pid' => $purchaseId,
                            'itype' => $it['type'],
                            'ing_id' => $it['ingredient_id'],
                            'prd_id' => $it['product_id'],
                            'qty' => $it['qty'],
                            'price' => $it['price'],
                            'subtotal' => $it['subtotal'],
                        ]);
                    }

                    $db->commit();
                    return ['id' => $purchaseId, 'po' => $poNumber];
                } catch (\Exception $e) {
                    if ($db->inTransaction()) {
                        $db->rollBack();
                    }
                    throw $e;
                }
            });

            $purchaseId = $result['id'];
            $poNumber = $result['po'];

            $this->auditLog('CREATE', 'purchases', $purchaseId, null, ['po' => $poNumber], "Membuat draft PO {$poNumber}");

            if ($autoReceive) {
                $purchaseModel = new Purchase();
                $purchaseModel->receivePurchase($purchaseId, Auth::id());
                $this->auditLog('RECEIVE', 'purchases', $purchaseId, null, ['po' => $poNumber], "Menerima barang PO {$poNumber} langsung");
                $this->flash('success', "Pembelian {$poNumber} berhasil disimpan dan stok otomatis bertambah!");
            } else {
                $this->flash('success', "Draft PO {$poNumber} berhasil disimpan. Klik 'Terima Barang' ketika fisik bahan tiba di gerai.");
            }

            $this->redirect("/purchases/show/{$purchaseId}");
        } catch (\Exception $e) {
            $this->flash('error', "Gagal membuat PO: " . $e->getMessage());
            $this->redirect('/purchases/create');
        }
    }

    public function show(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $purchaseModel = new Purchase();
        $purchase = $purchaseModel->findWithItems($id);

        if (!$purchase) {
            $this->flash('error', 'Dokumen pembelian tidak ditemukan.');
            $this->redirect('/purchases');
            return;
        }

        $this->render('purchases.show', [
            'title' => 'Detail Pembelian: ' . $purchase['purchase_number'],
            'purchase' => $purchase,
        ]);
    }

    public function receive(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        try {
            $purchaseModel = new Purchase();
            $purchaseModel->receivePurchase($id, Auth::id());
            $this->auditLog('RECEIVE', 'purchases', $id, null, null, "Penerimaan barang fisik PO ID {$id}");
            $this->flash('success', "Penerimaan barang berhasil dikonfirmasi. Saldo stok dan HPP telah diperbarui.");
        } catch (\Exception $e) {
            $this->flash('error', "Gagal menerima barang: " . $e->getMessage());
        }

        $this->redirect("/purchases/show/{$id}");
    }
}
