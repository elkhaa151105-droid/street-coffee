<?php
// app/Core/Database.php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require dirname(__DIR__, 2) . '/config/database.php';
            $dsn = "{$config['driver']}:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";

            try {
                self::$instance = new PDO($dsn, $config['username'], $config['password'], $config['options']);
            } catch (PDOException $e) {
                error_log("Database connection error: " . $e->getMessage());
                die("Koneksi database gagal. Silakan periksa konfigurasi database Anda.");
            }
        }

        return self::$instance;
    }

    public static function beginTransaction(): bool
    {
        return self::getConnection()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::getConnection()->commit();
    }

    public static function rollBack(): bool
    {
        if (self::getConnection()->inTransaction()) {
            return self::getConnection()->rollBack();
        }
        return false;
    }

    public static function lastInsertId(): string
    {
        return self::getConnection()->lastInsertId();
    }

    /**
     * Execute a callback under a named MySQL advisory lock to prevent concurrent race conditions.
     */
    public static function withAdvisoryLock(string $lockName, callable $callback, int $timeoutSeconds = 10): mixed
    {
        $db = self::getConnection();
        $lockStmt = $db->prepare("SELECT GET_LOCK(:lock_name, :timeout)");
        $lockStmt->bindValue('lock_name', $lockName);
        $lockStmt->bindValue('timeout', $timeoutSeconds, PDO::PARAM_INT);
        $lockStmt->execute();
        $acquired = (int)$lockStmt->fetchColumn();

        if ($acquired !== 1) {
            throw new \RuntimeException("Sistem sedang sibuk memproses permintaan serupa. Silakan coba lagi.");
        }

        try {
            return $callback($db);
        } finally {
            try {
                $relStmt = $db->prepare("SELECT RELEASE_LOCK(:lock_name)");
                $relStmt->execute(['lock_name' => $lockName]);
            } catch (\Throwable $e) {
                error_log("Failed to release advisory lock {$lockName}: " . $e->getMessage());
            }
        }
    }

    /**
     * Generate next sequential document number for a date prefix.
     * Callers must hold a transaction + advisory lock for concurrent safety.
     */
    public static function nextDocumentNumber(string $table, string $column, string $prefix, int $padLength = 4): string
    {
        $db = self::getConnection();
        $stmt = $db->prepare(
            "SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(`{$column}`, '-', -1) AS UNSIGNED)), 0) FROM `{$table}` WHERE `{$column}` LIKE :prefix"
        );
        $stmt->execute(['prefix' => $prefix . '%']);
        $seq = (int)$stmt->fetchColumn() + 1;
        return $prefix . str_pad((string)$seq, $padLength, '0', STR_PAD_LEFT);
    }
}
