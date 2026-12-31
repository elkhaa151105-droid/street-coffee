<?php
// app/Models/Category.php

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    public function allCategories(): array
    {
        return $this->fetchAll("
            SELECT c.*, COUNT(p.id) AS product_count 
            FROM `categories` c 
            LEFT JOIN `products` p ON p.category_id = c.id AND p.is_active = 1
            GROUP BY c.id 
            ORDER BY c.name ASC
        ");
    }

    public function allActive(): array
    {
        return $this->fetchAll("SELECT * FROM `categories` WHERE `is_active` = 1 ORDER BY `name` ASC");
    }

    public function hasProducts(int $id): bool
    {
        $stmt = $this->query("SELECT COUNT(*) FROM `products` WHERE `category_id` = :id", ['id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
