<?php
// database/backup.php - Database Backup and Restore Utility

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Env.php';
\App\Core\Env::load(dirname(__DIR__) . '/.env');

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_DATABASE') ?: 'street_coffee';
$dbUser = getenv('DB_USERNAME') ?: 'root';
$dbPass = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';

$backupDir = dirname(__DIR__) . '/storage/backups';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$action = $argv[1] ?? 'backup';

if ($action === 'backup') {
    $backupFile = $backupDir . '/backup_' . date('Ymd_His') . '.sql';
    echo "Memulai backup database '{$dbName}' ke {$backupFile}...\n";

    // PDO based dump
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $out = "-- STREET COFFEE POS BACKUP\n-- Date: " . date('Y-m-d H:i:s') . "\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $t) {
        $create = $pdo->query("SHOW CREATE TABLE `{$t}`")->fetch(PDO::FETCH_ASSOC);
        $out .= "DROP TABLE IF EXISTS `{$t}`;\n" . $create['Create Table'] . ";\n\n";

        $rows = $pdo->query("SELECT * FROM `{$t}`")->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($rows)) {
            $cols = array_keys($rows[0]);
            $colNames = '`' . implode('`, `', $cols) . '`';
            foreach ($rows as $row) {
                $vals = array_map(function ($v) use ($pdo) {
                    return $v === null ? 'NULL' : $pdo->quote((string)$v);
                }, array_values($row));
                $out .= "INSERT INTO `{$t}` ({$colNames}) VALUES (" . implode(', ', $vals) . ");\n";
            }
            $out .= "\n";
        }
    }

    $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
    file_put_contents($backupFile, $out);
    echo "Backup berhasil disimpan (" . number_format(filesize($backupFile) / 1024, 2) . " KB).\n";
    echo $backupFile;
} elseif ($action === 'restore') {
    $restoreFile = $argv[2] ?? null;
    if (!$restoreFile || !file_exists($restoreFile)) {
        die("File restore tidak ditemukan: {$restoreFile}\n");
    }

    echo "Memulihkan database '{$dbName}' dari {$restoreFile}...\n";
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $sql = file_get_contents($restoreFile);
    $pdo->exec($sql);
    echo "Database berhasil dipulihkan dari backup!\n";
}
