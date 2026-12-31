<?php
// app/Models/AuditLog.php

namespace App\Models;

use App\Core\Model;

class AuditLog extends Model
{
    protected string $table = 'audit_logs';

    public function getLogs(int $limit = 100): array
    {
        return $this->fetchAll("
            SELECT al.*, u.name AS user_name, u.role AS user_role
            FROM `audit_logs` al
            LEFT JOIN `users` u ON u.id = al.user_id
            ORDER BY al.id DESC
            LIMIT " . (int)$limit
        );
    }
}
