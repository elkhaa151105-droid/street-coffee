<?php
// app/Controllers/IngredientController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Ingredient;
use App\Models\StockMovement;
use App\Validators\Validator;

class IngredientController extends Controller
{
    public function index(Request $request): void
    {
        $ingredientModel = new Ingredient();
        $ingredients = $ingredientModel->allActive();

        $this->render('ingredients.index', [
            'title' => 'Master Bahan Baku',
            'ingredients' => $ingredients,
        ]);
    }

    public function store(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|min:2|max:50|unique:ingredients,code',
            'name' => 'required|min:2|max:150',
            'unit' => 'required|in:gram,ml,pcs',
            'unit_cost' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/ingredients');
            return;
        }

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $code = strtoupper(trim((string)$request->post('code')));
            $name = trim((string)$request->post('name'));
            $category = trim((string)$request->post('category')) ?: 'Umum';
            $unit = (string)$request->post('unit');
            $unitCost = (float)$request->post('unit_cost');
            $minStock = (float)$request->post('min_stock');
            $initialStock = max(0, (float)($request->post('initial_stock') ?? 0));

            $ingModel = new Ingredient();
            $id = $ingModel->insert([
                'code' => $code,
                'name' => $name,
                'category' => $category,
                'unit' => $unit,
                'min_stock' => $minStock,
                'stock_balance' => $initialStock,
                'unit_cost' => $unitCost,
                'is_active' => 1,
            ]);

            if ($initialStock > 0) {
                $movementModel = new StockMovement();
                $movementModel->record(
                    'ingredient',
                    $id,
                    null,
                    'initial',
                    'manual',
                    null,
                    $initialStock,
                    0,
                    $initialStock,
                    Auth::id(),
                    'Saldo Stok Awal Bahan Baru'
                );
            }

            $db->commit();
            $this->auditLog('CREATE', 'ingredients', $id, null, ['name' => $name], "Menambah bahan baku {$name}");
            $this->flash('success', "Bahan baku '{$name}' berhasil ditambahkan.");
            $this->redirect('/ingredients');

        } catch (\Exception $e) {
            $db->rollBack();
            $this->flash('error', "Gagal menambah bahan: " . $e->getMessage());
            $this->redirect('/ingredients');
        }
    }

    public function update(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $ingModel = new Ingredient();
        $ingredient = $ingModel->find($id);

        if (!$ingredient) {
            $this->flash('error', 'Bahan baku tidak ditemukan.');
            $this->redirect('/ingredients');
            return;
        }

        $validator = Validator::make($request->all(), [
            'code' => "required|min:2|max:50|unique:ingredients,code,{$id}",
            'name' => 'required|min:2|max:150',
            'unit' => 'required|in:gram,ml,pcs',
            'unit_cost' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/ingredients');
            return;
        }

        $code = strtoupper(trim((string)$request->post('code')));
        $name = trim((string)$request->post('name'));
        $category = trim((string)$request->post('category')) ?: ($ingredient['category'] ?: 'Umum');
        $unit = (string)$request->post('unit');
        $unitCost = (float)$request->post('unit_cost');
        $minStock = (float)$request->post('min_stock');

        $ingModel->update($id, [
            'code' => $code,
            'name' => $name,
            'category' => $category,
            'unit' => $unit,
            'min_stock' => $minStock,
            'unit_cost' => $unitCost,
        ]);

        $this->auditLog('UPDATE', 'ingredients', $id, $ingredient, ['name' => $name], "Memperbarui master bahan {$name}");
        $this->flash('success', "Bahan baku '{$name}' berhasil diperbarui.");
        $this->redirect('/ingredients');
    }
}
