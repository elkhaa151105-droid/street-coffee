<?php
// app/Models/Setting.php

namespace App\Models;

use App\Core\Model;

class Setting extends Model
{
    protected string $table = 'settings';

    public static function get(string $key, ?string $default = null): ?string
    {
        $db = self::getDb();
        $stmt = $db->prepare("SELECT `setting_value` FROM `settings` WHERE `setting_key` = :key LIMIT 1");
        $stmt->execute(['key' => $key]);
        $val = $stmt->fetchColumn();
        return $val !== false ? (string)$val : $default;
    }

    public static function set(string $key, ?string $value, ?string $description = null): void
    {
        $db = self::getDb();
        $stmt = $db->prepare("
            INSERT INTO `settings` (`setting_key`, `setting_value`, `description`)
            VALUES (:key, :val, :desc)
            ON DUPLICATE KEY UPDATE `setting_value` = :val_up
        ");
        $stmt->execute([
            'key' => $key,
            'val' => $value,
            'desc' => $description,
            'val_up' => $value,
        ]);
    }

    public function allSettings(): array
    {
        return $this->fetchAll("SELECT * FROM `settings` ORDER BY `setting_key` ASC");
    }
}
