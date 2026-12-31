<?php
// app/Core/Model.php

namespace App\Core;

use PDO;
use PDOStatement;

abstract class Model
{
    protected static ?PDO $db = null;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        if (self::$db === null) {
            self::$db = Database::getConnection();
        }
    }

    public static function getDb(): PDO
    {
        if (self::$db === null) {
            self::$db = Database::getConnection();
        }
        return self::$db;
    }

    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetch(string $sql, array $params = []): ?array
    {
        $stmt = $this->query($sql, $params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        return $this->fetch("SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id LIMIT 1", ['id' => $id]);
    }

    public function all(string $orderBy = 'id DESC'): array
    {
        return $this->fetchAll("SELECT * FROM `{$this->table}` ORDER BY {$orderBy}");
    }

    public function insert(array $data): int
    {
        $keys = array_keys($data);
        $fields = implode('`, `', $keys);
        $placeholders = ':' . implode(', :', $keys);

        $sql = "INSERT INTO `{$this->table}` (`{$fields}`) VALUES ({$placeholders})";
        $this->query($sql, $data);
        return (int)self::getDb()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        foreach (array_keys($data) as $key) {
            $fields[] = "`{$key}` = :{$key}";
        }
        $fieldsSql = implode(', ', $fields);

        $data['id'] = $id;
        $sql = "UPDATE `{$this->table}` SET {$fieldsSql} WHERE `{$this->primaryKey}` = :id";
        $this->query($sql, $data);
        return true;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id";
        $this->query($sql, ['id' => $id]);
        return true;
    }
}
