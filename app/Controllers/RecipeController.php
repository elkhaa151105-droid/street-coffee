<?php
// app/Controllers/RecipeController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Ingredient;
use App\Models\ProductVariant;
use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index(Request $request): void
    {
        $recipeModel = new Recipe();
        $recipes = $recipeModel->allRecipesSummary();

        $this->render('recipes.index', [
            'title' => 'Resep Menu & Analisis HPP',
            'recipes' => $recipes,
        ]);
    }

    public function edit(Request $request, array $params): void
    {
        $variantId = (int)$params['id'];
        $db = Database::getConnection();

        $stmt = $db->prepare("
            SELECT pv.*, p.name AS product_name, p.sku
            FROM `product_variants` pv
            JOIN `products` p ON p.id = pv.product_id
            WHERE pv.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $variantId]);
        $variant = $stmt->fetch();

        if (!$variant) {
            $this->flash('error', 'Varian menu tidak ditemukan.');
            $this->redirect('/recipes');
            return;
        }

        $recipeModel = new Recipe();
        $recipeItems = $recipeModel->getByVariantId($variantId);

        $ingModel = new Ingredient();
        $allIngredients = $ingModel->allActive();

        $this->render('recipes.edit', [
            'title' => 'Atur Resep: ' . $variant['product_name'] . ' (' . $variant['variant_name'] . ')',
            'variant' => $variant,
            'recipeItems' => $recipeItems,
            'allIngredients' => $allIngredients,
        ]);
    }

    public function update(Request $request, array $params): void
    {
        $variantId = (int)$params['id'];
        $ingredientIds = $request->post('ingredient_ids') ?? [];
        $quantities = $request->post('quantities') ?? [];

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            // Delete existing recipe rows
            $delStmt = $db->prepare("DELETE FROM `recipes` WHERE `variant_id` = :vid");
            $delStmt->execute(['vid' => $variantId]);

            $seenIngredients = [];
            $insStmt = $db->prepare("
                INSERT INTO `recipes` (`variant_id`, `ingredient_id`, `quantity`, `unit`)
                VALUES (:vid, :iid, :qty, :unit)
            ");

            if (!empty($ingredientIds) && is_array($ingredientIds)) {
                $ingModel = new Ingredient();
                foreach ($ingredientIds as $idx => $iid) {
                    $iid = (int)$iid;
                    $qty = isset($quantities[$idx]) ? (float)$quantities[$idx] : 0;

                    if ($iid > 0 && $qty > 0) {
                        if (in_array($iid, $seenIngredients)) {
                            continue; // Prevent duplicate
                        }
                        $seenIngredients[] = $iid;

                        $ing = $ingModel->find($iid);
                        if ($ing) {
                            $insStmt->execute([
                                'vid' => $variantId,
                                'iid' => $iid,
                                'qty' => $qty,
                                'unit' => $ing['unit'],
                            ]);
                        }
                    }
                }
            }

            $db->commit();
            $this->auditLog('UPDATE', 'recipes', $variantId, null, ['ingredients_count' => count($seenIngredients)], "Memperbarui formula resep varian ID {$variantId}");
            $this->flash('success', 'Formula resep dan estimasi HPP berhasil diperbarui.');
            $this->redirect('/recipes');

        } catch (\Exception $e) {
            $db->rollBack();
            $this->flash('error', "Gagal menyimpan resep: " . $e->getMessage());
            $this->redirect("/recipes/edit/{$variantId}");
        }
    }
}
