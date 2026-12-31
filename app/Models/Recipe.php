<?php
// app/Models/Recipe.php

namespace App\Models;

use App\Core\Model;

class Recipe extends Model
{
    protected string $table = 'recipes';

    public function getByVariantId(int $variantId): array
    {
        return $this->fetchAll("
            SELECT r.*, i.name AS ingredient_name, i.code AS ingredient_code, 
                   i.unit_cost, i.unit AS ingredient_unit,
                   (r.quantity * i.unit_cost) AS item_hpp
            FROM `recipes` r
            JOIN `ingredients` i ON i.id = r.ingredient_id
            WHERE r.variant_id = :variant_id
            ORDER BY i.name ASC
        ", ['variant_id' => $variantId]);
    }

    public function calculateHpp(int $variantId): float
    {
        $stmt = $this->query("
            SELECT COALESCE(SUM(r.quantity * i.unit_cost), 0.00) AS total_hpp
            FROM `recipes` r
            JOIN `ingredients` i ON i.id = r.ingredient_id
            WHERE r.variant_id = :variant_id
        ", ['variant_id' => $variantId]);
        return (float)$stmt->fetchColumn();
    }

    public function allRecipesSummary(): array
    {
        return $this->fetchAll("
            SELECT p.name AS product_name, p.id AS product_id,
                   pv.id AS variant_id, pv.variant_name, pv.price,
                   COUNT(r.id) AS ingredient_count,
                   COALESCE(SUM(r.quantity * i.unit_cost), 0.00) AS calculated_hpp
            FROM `product_variants` pv
            JOIN `products` p ON p.id = pv.product_id
            LEFT JOIN `recipes` r ON r.variant_id = pv.id
            LEFT JOIN `ingredients` i ON i.id = r.ingredient_id
            WHERE p.is_active = 1 AND pv.is_active = 1 AND p.product_type = 'recipe'
            GROUP BY pv.id, p.name, p.id, pv.variant_name, pv.price
            ORDER BY p.name ASC, pv.price ASC
        ");
    }
}
