<?php
// app/Controllers/InventoryController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\StockMovement;
use App\Validators\Validator;

class InventoryController extends Controller
{
    public function index(Request $request): void
    {
        $ingModel = new Ingredient();
        $ingredients = $ingModel->allActive();

        $prodModel = new Product();
        $allProducts = $prodModel->allWithCategory();
        $packagedProducts = array_filter($allProducts, fn($p) => $p['product_type'] === 'packaged');

        // Movements history
        $movementModel = new StockMovement();
        $movementType = $request->get('type');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $movements = $movementModel->getHistory(100, $movementType, $startDate, $endDate);

        // Calculate total inventory valuation
        $totalValuation = 0.0;
        foreach ($ingredients as $ing) {
            $totalValuation += ((float)$ing['stock_balance'] * (float)$ing['unit_cost']);
        }
        foreach ($packagedProducts as $pp) {
            $totalValuation += ((float)$pp['packaged_stock'] * (float)$pp['packaged_unit_cost']);
        }

        $this->render('inventory.index', [
            'title' => 'Manajemen Persediaan & Stok Opname',
            'ingredients' => $ingredients,
            'packagedProducts' => $packagedProducts,
            'movements' => $movements,
            'totalValuation' => $totalValuation,
            'filterType' => $movementType,
            'filterStart' => $startDate,
            'filterEnd' => $endDate,
        ]);
    }

    public function adjust(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'item' => 'required',
            'movement_type' => 'required|in:adjustment,waste',
            'actual_stock' => 'required|numeric|min:0',
            'notes' => 'required|min:3',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/inventory');
            return;
        }

        $itemVal = (string)$request->post('item');
        if (!str_contains($itemVal, ':')) {
            $this->flash('error', 'Format item stok tidak valid.');
            $this->redirect('/inventory');
            return;
        }
        [$type, $id] = explode(':', $itemVal, 2);
        $id = (int)$id;
        if (!in_array($type, ['ingredient', 'packaged'], true) || $id <= 0) {
            $this->flash('error', 'Item stok yang dipilih tidak valid.');
            $this->redirect('/inventory');
            return;
        }

        $movementType = (string)$request->post('movement_type');
        $actualStock = (float)$request->post('actual_stock');
        $notes = trim((string)$request->post('notes'));

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $movementModel = new StockMovement();

            if ($type === 'ingredient') {
                $stmt = $db->prepare("SELECT * FROM `ingredients` WHERE `id` = :id FOR UPDATE");
                $stmt->execute(['id' => $id]);
                $ingredient = $stmt->fetch();

                if (!$ingredient) {
                    throw new \Exception("Bahan baku tidak ditemukan.");
                }

                $beforeStock = (float)$ingredient['stock_balance'];
                $diff = $actualStock - $beforeStock;

                $upStmt = $db->prepare("UPDATE `ingredients` SET `stock_balance` = :act WHERE `id` = :id");
                $upStmt->execute(['act' => $actualStock, 'id' => $id]);

                $movementModel->record(
                    'ingredient',
                    $id,
                    null,
                    $movementType,
                    'manual',
                    null,
                    $diff,
                    $beforeStock,
                    $actualStock,
                    Auth::id(),
                    $notes
                );

                $itemName = $ingredient['name'];
            } else {
                $stmt = $db->prepare("SELECT * FROM `products` WHERE `id` = :id FOR UPDATE");
                $stmt->execute(['id' => $id]);
                $prod = $stmt->fetch();

                if (!$prod) {
                    throw new \Exception("Produk kemasan tidak ditemukan.");
                }

                $beforeStock = (float)$prod['packaged_stock'];
                $diff = $actualStock - $beforeStock;

                $upStmt = $db->prepare("UPDATE `products` SET `packaged_stock` = :act WHERE `id` = :id");
                $upStmt->execute(['act' => $actualStock, 'id' => $id]);

                $movementModel->record(
                    'packaged',
                    null,
                    $id,
                    $movementType,
                    'manual',
                    null,
                    $diff,
                    $beforeStock,
                    $actualStock,
                    Auth::id(),
                    $notes
                );

                $itemName = $prod['name'];
            }

            $db->commit();
            $this->auditLog('STOCK_ADJUST', $type === 'ingredient' ? 'ingredients' : 'products', $id, ['before' => $beforeStock], ['after' => $actualStock], "Penyesuaian stok {$itemName} ({$notes})");
            $this->flash('success', "Penyesuaian stok '{$itemName}' berhasil disimpan.");
            $this->redirect('/inventory');

        } catch (\Exception $e) {
            $db->rollBack();
            $this->flash('error', "Gagal menyesuaikan stok: " . $e->getMessage());
            $this->redirect('/inventory');
        }
    }
}
