<?php
// app/Models/ProductVariant.php

namespace App\Models;

use App\Core\Model;

class ProductVariant extends Model
{
    protected string $table = 'product_variants';

    public function getByProductId(int $productId): array
    {
        return $this->fetchAll("
            SELECT pv.*, 
                   COALESCE((
                       SELECT SUM(r.quantity * i.unit_cost)
                       FROM `recipes` r
                       JOIN `ingredients` i ON i.id = r.ingredient_id
                       WHERE r.variant_id = pv.id
                   ), 0.00) AS hpp_estimate
            FROM `product_variants` pv 
            WHERE pv.product_id = :product_id AND pv.is_active = 1
            ORDER BY pv.price ASC
        ", ['product_id' => $productId]);
    }
}
