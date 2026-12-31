<?php
// app/Controllers/ExpenseController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Expense;
use App\Models\Shift;
use App\Validators\Validator;

class ExpenseController extends Controller
{
    public function index(Request $request): void
    {
        $expenseModel = new Expense();
        $filters = [
            'start_date' => $request->get('start_date', date('Y-m-01')),
            'end_date' => $request->get('end_date', date('Y-m-d')),
            'category' => $request->get('category'),
        ];
        $expenses = $expenseModel->allExpenses($filters);

        $totalFiltered = 0.0;
        foreach ($expenses as $e) {
            $totalFiltered += (float)$e['amount'];
        }

        $activeShift = Shift::getActiveShift();

        $this->render('expenses.index', [
            'title' => 'Pencatatan Biaya Operasional',
            'expenses' => $expenses,
            'filters' => $filters,
            'totalFiltered' => $totalFiltered,
            'activeShift' => $activeShift,
        ]);
    }

    public function store(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required',
            'amount' => 'required|numeric|min:500',
            'expense_date' => 'required',
            'payment_source' => 'required|in:cash_drawer,bank',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/expenses');
            return;
        }

        $category = trim((string)$request->post('category'));
        $amount = (float)$request->post('amount');
        $expenseDate = (string)$request->post('expense_date');
        $paymentSource = (string)$request->post('payment_source');
        $notes = $request->post('notes');

        try {
            $result = Database::withAdvisoryLock('sc_doc_exp', function ($db) use (
                $category,
                $amount,
                $expenseDate,
                $paymentSource,
                $notes
            ) {
                $db->beginTransaction();
                try {
                    $expNumber = Database::nextDocumentNumber('expenses', 'expense_number', 'EXP-' . date('Ymd') . '-', 3);
                    $shiftId = null;

                    if ($paymentSource === 'cash_drawer') {
                        $shiftStmt = $db->prepare("SELECT `id` FROM `cash_shifts` WHERE `status` = 'open' ORDER BY `id` DESC LIMIT 1 FOR UPDATE");
                        $shiftStmt->execute();
                        $shiftRow = $shiftStmt->fetch();
                        if (!$shiftRow) {
                            throw new \Exception("Tidak dapat mengambil kas laci: Kasir belum membuka shift aktif.");
                        }
                        $shiftId = (int)$shiftRow['id'];

                        $upShift = $db->prepare("
                            UPDATE `cash_shifts`
                            SET `cash_out` = `cash_out` + :amount1,
                                `expected_cash` = `expected_cash` - :amount2
                            WHERE `id` = :id
                        ");
                        $upShift->execute(['amount1' => $amount, 'amount2' => $amount, 'id' => $shiftId]);
                    }

                    $insStmt = $db->prepare("
                        INSERT INTO `expenses` (`expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`)
                        VALUES (:num, :cat, :amount, :edate, :source, :shift_id, :uid, :notes)
                    ");
                    $insStmt->execute([
                        'num' => $expNumber,
                        'cat' => $category,
                        'amount' => $amount,
                        'edate' => $expenseDate,
                        'source' => $paymentSource,
                        'shift_id' => $shiftId,
                        'uid' => Auth::id(),
                        'notes' => $notes,
                    ]);

                    $expenseId = (int)$db->lastInsertId();
                    $db->commit();
                    return ['id' => $expenseId, 'num' => $expNumber];
                } catch (\Exception $e) {
                    if ($db->inTransaction()) {
                        $db->rollBack();
                    }
                    throw $e;
                }
            });

            $this->auditLog('CREATE', 'expenses', $result['id'], null, ['amount' => $amount, 'category' => $category], "Mencatat pengeluaran {$result['num']} sebesar Rp " . number_format($amount, 0));
            $this->flash('success', "Pengeluaran {$result['num']} berhasil dicatat.");
            $this->redirect('/expenses');
        } catch (\Exception $e) {
            $this->flash('error', "Gagal mencatat pengeluaran: " . $e->getMessage());
            $this->redirect('/expenses');
        }
    }
}
