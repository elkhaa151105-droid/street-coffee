<?php
// app/Models/Ingredient.php

namespace App\Models;

use App\Core\Model;

class Ingredient extends Model
{
    protected string $table = 'ingredients';

    public function allActive(): array
    {
        return $this->fetchAll("
            SELECT * FROM `ingredients` 
            WHERE `is_active` = 1 
            ORDER BY `category` ASC, `name` ASC
        ");
    }

    public function getLowStock(): array
    {
        return $this->fetchAll("
            SELECT * FROM `ingredients` 
            WHERE `is_active` = 1 AND `stock_balance` <= `min_stock` 
            ORDER BY (`stock_balance` - `min_stock`) ASC
        ");
    }

    public function countLowStock(): int
    {
        $stmt = $this->query("SELECT COUNT(*) FROM `ingredients` WHERE `is_active` = 1 AND `stock_balance` <= `min_stock`");
        return (int)$stmt->fetchColumn();
    }
}
