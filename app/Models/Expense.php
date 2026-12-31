<?php
// app/Models/Expense.php

namespace App\Models;

use App\Core\Model;

class Expense extends Model
{
    protected string $table = 'expenses';

    public function allExpenses(array $filters = [], int $limit = 100): array
    {
        $sql = "
            SELECT e.*, u.name AS user_name, s.shift_date
            FROM `expenses` e
            JOIN `users` u ON u.id = e.user_id
            LEFT JOIN `cash_shifts` s ON s.id = e.shift_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['start_date'])) {
            $sql .= " AND e.expense_date >= :start_date";
            $params['start_date'] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $sql .= " AND e.expense_date <= :end_date";
            $params['end_date'] = $filters['end_date'];
        }

        if (!empty($filters['category'])) {
            $sql .= " AND e.category = :category";
            $params['category'] = $filters['category'];
        }

        $sql .= " ORDER BY e.id DESC LIMIT " . (int)$limit;
        return $this->fetchAll($sql, $params);
    }

    public function totalExpensesBetween(string $startDate, string $endDate): float
    {
        $stmt = $this->query("
            SELECT COALESCE(SUM(amount), 0.00) 
            FROM `expenses` 
            WHERE `expense_date` >= :start AND `expense_date` <= :end
        ", ['start' => $startDate, 'end' => $endDate]);
        return (float)$stmt->fetchColumn();
    }
}
