<?php
// app/Models/Shift.php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use Exception;

class Shift extends Model
{
    protected string $table = 'cash_shifts';

    public static function getActiveShift(?int $userId = null): ?array
    {
        $db = self::getDb();
        $sql = "SELECT s.*, u.name AS user_name FROM `cash_shifts` s JOIN `users` u ON u.id = s.user_id WHERE s.status = 'open'";
        $params = [];
        if ($userId !== null) {
            $sql .= " AND s.user_id = :user_id";
            $params['user_id'] = $userId;
        }
        $sql .= " ORDER BY s.id DESC LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function openShift(int $userId, float $openingCash, ?string $notes = null): int
    {
        return Database::withAdvisoryLock('sc_shift_open', function () use ($userId, $openingCash, $notes) {
            if (self::getActiveShift() !== null) {
                throw new Exception("Masih ada shift kasir yang sedang aktif. Tutup shift tersebut terlebih dahulu.");
            }

            return $this->insert([
                'user_id' => $userId,
                'shift_date' => date('Y-m-d'),
                'start_time' => date('Y-m-d H:i:s'),
                'opening_cash' => $openingCash,
                'cash_sales' => 0.00,
                'qris_sales' => 0.00,
                'cash_in' => 0.00,
                'cash_out' => 0.00,
                'expected_cash' => $openingCash,
                'status' => 'open',
                'notes' => $notes,
            ]);
        });
    }

    public function updateSales(int $shiftId, string $paymentMethod, float $amount): void
    {
        if ($paymentMethod === 'cash') {
            $sql = "
                UPDATE `cash_shifts`
                SET `cash_sales` = `cash_sales` + :amount1,
                    `expected_cash` = `expected_cash` + :amount2
                WHERE `id` = :id
            ";
            $this->query($sql, ['amount1' => $amount, 'amount2' => $amount, 'id' => $shiftId]);
        } else {
            $sql = "
                UPDATE `cash_shifts`
                SET `qris_sales` = `qris_sales` + :amount
                WHERE `id` = :id
            ";
            $this->query($sql, ['amount' => $amount, 'id' => $shiftId]);
        }
    }

    public function closeShift(int $shiftId, float $actualCash, ?string $notes = null): ?array
    {
        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $stmt = $db->prepare("SELECT * FROM `cash_shifts` WHERE `id` = :id AND `status` = 'open' FOR UPDATE");
            $stmt->execute(['id' => $shiftId]);
            $shift = $stmt->fetch();

            if (!$shift) {
                if ($startedTx && $db->inTransaction()) {
                    $db->rollBack();
                }
                return null;
            }

            $expected = (float)$shift['opening_cash'] + (float)$shift['cash_sales'] + (float)$shift['cash_in'] - (float)$shift['cash_out'];
            $diff = $actualCash - $expected;
            $closingNotes = $shift['notes'] ? $shift['notes'] . ($notes ? ' | Penutupan: ' . $notes : '') : $notes;

            $upStmt = $db->prepare("
                UPDATE `cash_shifts`
                SET `end_time` = NOW(),
                    `expected_cash` = :expected,
                    `actual_cash` = :actual,
                    `difference` = :diff,
                    `status` = 'closed',
                    `notes` = :closing_notes
                WHERE `id` = :id
            ");

            $upStmt->execute([
                'expected' => $expected,
                'actual' => $actualCash,
                'diff' => $diff,
                'closing_notes' => $closingNotes,
                'id' => $shiftId,
            ]);

            if ($startedTx) {
                $db->commit();
            }

            return [
                'expected' => $expected,
                'actual' => $actualCash,
                'difference' => $diff,
            ];
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public function getShiftHistory(int $limit = 30): array
    {
        return $this->fetchAll("
            SELECT s.*, u.name AS user_name,
                   (SELECT COUNT(*) FROM `sales` sl WHERE sl.shift_id = s.id) AS total_transactions
            FROM `cash_shifts` s
            JOIN `users` u ON u.id = s.user_id
            ORDER BY s.id DESC
            LIMIT " . (int)$limit
        );
    }
}
