<?php
// app/Models/StockMovement.php

namespace App\Models;

use App\Core\Model;

class StockMovement extends Model
{
    protected string $table = 'stock_movements';

    public function record(
        string $itemType,
        ?int $ingredientId,
        ?int $productId,
        string $movementType,
        string $referenceType,
        ?int $referenceId,
        float $quantity,
        float $beforeStock,
        float $afterStock,
        int $userId,
        ?string $notes = null
    ): int {
        return $this->insert([
            'item_type' => $itemType,
            'ingredient_id' => $ingredientId,
            'product_id' => $productId,
            'movement_type' => $movementType,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'quantity' => $quantity,
            'before_stock' => $beforeStock,
            'after_stock' => $afterStock,
            'user_id' => $userId,
            'notes' => $notes,
        ]);
    }

    public function getHistory(int $limit = 50, ?string $type = null, ?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "
            SELECT sm.*, u.name AS user_name,
                   CASE 
                       WHEN sm.item_type = 'ingredient' THEN i.name
                       ELSE p.name
                   END AS item_name,
                   CASE 
                       WHEN sm.item_type = 'ingredient' THEN i.unit
                       ELSE 'pcs'
                   END AS item_unit
            FROM `stock_movements` sm
            JOIN `users` u ON u.id = sm.user_id
            LEFT JOIN `ingredients` i ON i.id = sm.ingredient_id
            LEFT JOIN `products` p ON p.id = sm.product_id
            WHERE 1=1
        ";
        $params = [];

        if ($type) {
            $sql .= " AND sm.movement_type = :type";
            $params['type'] = $type;
        }

        if ($startDate) {
            $sql .= " AND DATE(sm.created_at) >= :start_date";
            $params['start_date'] = $startDate;
        }

        if ($endDate) {
            $sql .= " AND DATE(sm.created_at) <= :end_date";
            $params['end_date'] = $endDate;
        }

        $sql .= " ORDER BY sm.id DESC LIMIT " . (int)$limit;
        return $this->fetchAll($sql, $params);
    }
}
