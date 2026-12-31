<?php
// app/Models/Product.php

namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';

    public function allWithCategory(bool $onlyActive = true): array
    {
        $where = $onlyActive ? 'WHERE p.is_active = 1' : '';
        return $this->fetchAll("
            SELECT p.*, c.name AS category_name,
                   (SELECT COUNT(*) FROM `product_variants` pv WHERE pv.product_id = p.id AND pv.is_active = 1) AS variant_count
            FROM `products` p
            JOIN `categories` c ON c.id = p.category_id
            {$where}
            ORDER BY p.is_active DESC, c.name ASC, p.name ASC
        ");
    }

    public function allAvailableForPos(): array
    {
        return $this->fetchAll("
            SELECT p.*, c.name AS category_name
            FROM `products` p
            JOIN `categories` c ON c.id = p.category_id
            WHERE p.is_active = 1 AND p.is_available = 1 AND c.is_active = 1
            ORDER BY c.name ASC, p.name ASC
        ");
    }

    public function countLowStockPackaged(): int
    {
        $stmt = $this->query("
            SELECT COUNT(*) FROM `products`
            WHERE `is_active` = 1 AND `product_type` = 'packaged' AND `packaged_stock` <= `packaged_min_stock`
        ");
        return (int)$stmt->fetchColumn();
    }

    public function getLowStockPackaged(): array
    {
        return $this->fetchAll("
            SELECT p.*, c.name AS category_name
            FROM `products` p
            JOIN `categories` c ON c.id = p.category_id
            WHERE p.is_active = 1 AND p.product_type = 'packaged' AND p.packaged_stock <= p.packaged_min_stock
            ORDER BY (p.packaged_stock - p.packaged_min_stock) ASC
        ");
    }

    public function findWithDetails(int $id): ?array
    {
        $product = $this->fetch("
            SELECT p.*, c.name AS category_name
            FROM `products` p
            JOIN `categories` c ON c.id = p.category_id
            WHERE p.id = :id LIMIT 1
        ", ['id' => $id]);

        if ($product) {
            $variantModel = new ProductVariant();
            $product['variants'] = $variantModel->getByProductId($id);
        }

        return $product;
    }
}
