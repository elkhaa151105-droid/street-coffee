<?php
// app/Models/Sale.php

namespace App\Models;

use App\Core\Model;

class Sale extends Model
{
    protected string $table = 'sales';

    public function findWithDetails(int $id): ?array
    {
        $sale = $this->fetch("
            SELECT s.*, u.name AS cashier_name, sh.shift_date
            FROM `sales` s
            JOIN `users` u ON u.id = s.user_id
            JOIN `cash_shifts` sh ON sh.id = s.shift_id
            WHERE s.id = :id LIMIT 1
        ", ['id' => $id]);

        if ($sale) {
            $sale['items'] = $this->fetchAll("
                SELECT si.*, p.sku, p.product_type
                FROM `sale_items` si
                JOIN `products` p ON p.id = si.product_id
                WHERE si.sale_id = :id
            ", ['id' => $id]);

            $sale['payment'] = $this->fetch("
                SELECT p.*, u.name AS verified_by_name
                FROM `payments` p
                JOIN `users` u ON u.id = p.verified_by
                WHERE p.sale_id = :id LIMIT 1
            ", ['id' => $id]);

            $sale['correction'] = $this->fetch("
                SELECT sc.*, req.name AS requester_name, app.name AS approver_name
                FROM `sale_corrections` sc
                JOIN `users` req ON req.id = sc.requested_by
                JOIN `users` app ON app.id = sc.approved_by
                WHERE sc.sale_id = :id LIMIT 1
            ", ['id' => $id]);
        }

        return $sale;
    }

    public function findBySaleNumber(string $saleNumber): ?array
    {
        $res = $this->fetch("SELECT id FROM `sales` WHERE `sale_number` = :num LIMIT 1", ['num' => $saleNumber]);
        return $res ? $this->findWithDetails((int)$res['id']) : null;
    }

    public function findByIdempotencyKey(string $key): ?array
    {
        $res = $this->fetch("SELECT id FROM `sales` WHERE `idempotency_key` = :key LIMIT 1", ['key' => $key]);
        return $res ? $this->findWithDetails((int)$res['id']) : null;
    }

    /**
     * Build shared WHERE clause and bound parameters for sales queries.
     *
     * @return array{where: string, params: array}
     */
    private function buildFilterClause(array $filters): array
    {
        $where = " WHERE 1=1";
        $params = [];

        if (!empty($filters['start_date'])) {
            $where .= " AND DATE(s.created_at) >= :start_date";
            $params['start_date'] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $where .= " AND DATE(s.created_at) <= :end_date";
            $params['end_date'] = $filters['end_date'];
        }

        if (!empty($filters['shift_id'])) {
            $where .= " AND s.shift_id = :shift_id";
            $params['shift_id'] = $filters['shift_id'];
        }

        if (!empty($filters['payment_method'])) {
            $where .= " AND s.payment_method = :payment_method";
            $params['payment_method'] = $filters['payment_method'];
        }

        if (!empty($filters['status'])) {
            $where .= " AND s.payment_status = :status";
            $params['status'] = $filters['status'];
        }

        return ['where' => $where, 'params' => $params];
    }

    public function allSales(array $filters = [], int $limit = 100): array
    {
        $filter = $this->buildFilterClause($filters);
        $sql = "
            SELECT s.*, u.name AS cashier_name,
                   (SELECT COUNT(*) FROM `sale_items` si WHERE si.sale_id = s.id) AS total_items
            FROM `sales` s
            JOIN `users` u ON u.id = s.user_id
            {$filter['where']}
            ORDER BY s.id DESC
            LIMIT " . (int)$limit;

        return $this->fetchAll($sql, $filter['params']);
    }

    /**
     * Compute full-range aggregate KPIs for paid sales matching filters (unbounded by display LIMIT).
     */
    public function summarizePaidSales(array $filters = []): array
    {
        $filter = $this->buildFilterClause($filters);
        $sql = "
            SELECT
                COUNT(*) AS total_paid_trx,
                COALESCE(SUM(s.total_amount), 0.00) AS total_revenue,
                COALESCE(SUM(s.discount_amount), 0.00) AS total_discount
            FROM `sales` s
            {$filter['where']} AND s.payment_status = 'paid'
        ";

        $row = $this->fetch($sql, $filter['params']) ?: [];
        $totalPaidTrx = (int)($row['total_paid_trx'] ?? 0);
        $totalRevenue = (float)($row['total_revenue'] ?? 0.0);
        $totalDiscount = (float)($row['total_discount'] ?? 0.0);

        return [
            'total_paid_trx' => $totalPaidTrx,
            'total_revenue' => $totalRevenue,
            'total_discount' => $totalDiscount,
            'avg_basket' => $totalPaidTrx > 0 ? $totalRevenue / $totalPaidTrx : 0.0,
        ];
    }
}
