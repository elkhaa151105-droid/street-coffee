<?php
// app/Controllers/ShiftController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\Shift;
use App\Validators\Validator;

class ShiftController extends Controller
{
    public function index(Request $request): void
    {
        $shiftModel = new Shift();
        $activeShift = Shift::getActiveShift();
        $history = $shiftModel->getShiftHistory(30);

        $this->render('shifts.index', [
            'title' => 'Shift Kasir & Rekonsiliasi Kas',
            'activeShift' => $activeShift,
            'history' => $history,
        ]);
    }

    public function showOpen(Request $request): void
    {
        $activeShift = Shift::getActiveShift();
        if ($activeShift) {
            $this->flash('info', 'Shift kasir saat ini sudah aktif.');
            $this->redirect('/pos');
            return;
        }

        $this->render('shifts.open', [
            'title' => 'Buka Shift Kasir Baru',
        ]);
    }

    public function open(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'opening_cash' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/shifts/open');
            return;
        }

        $openingCash = (float)$request->post('opening_cash');
        $notes = $request->post('notes');

        try {
            $shiftModel = new Shift();
            $id = $shiftModel->openShift(Auth::id(), $openingCash, $notes);

            $this->auditLog('OPEN_SHIFT', 'cash_shifts', $id, null, ['opening_cash' => $openingCash], "Membuka shift kasir #{$id} dengan modal Rp " . number_format($openingCash, 0));
            $this->flash('success', "Shift kasir berhasil dibuka! Selamat bertugas.");
            $this->redirect('/pos');
        } catch (\Exception $e) {
            $this->flash('warning', $e->getMessage());
            $this->redirect('/shifts');
        }
    }

    public function showClose(Request $request): void
    {
        $activeShift = Shift::getActiveShift();
        if (!$activeShift) {
            $this->flash('warning', 'Tidak ada shift kasir yang sedang aktif.');
            $this->redirect('/shifts');
            return;
        }

        $expected = (float)$activeShift['opening_cash'] + (float)$activeShift['cash_sales'] + (float)$activeShift['cash_in'] - (float)$activeShift['cash_out'];

        $this->render('shifts.close', [
            'title' => 'Tutup Shift Kasir #' . $activeShift['id'],
            'shift' => $activeShift,
            'expectedCash' => $expected,
        ]);
    }

    public function close(Request $request): void
    {
        $activeShift = Shift::getActiveShift();
        if (!$activeShift) {
            $this->flash('warning', 'Tidak ada shift kasir yang sedang aktif.');
            $this->redirect('/shifts');
            return;
        }

        $validator = Validator::make($request->all(), [
            'actual_cash' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/shifts/close');
            return;
        }

        $actualCash = (float)$request->post('actual_cash');
        $notes = $request->post('notes');

        $shiftModel = new Shift();
        $closedSummary = $shiftModel->closeShift((int)$activeShift['id'], $actualCash, $notes);
        if (!$closedSummary) {
            $this->flash('warning', 'Shift ini sudah ditutup sebelumnya.');
            $this->redirect('/shifts');
            return;
        }

        $expected = $closedSummary['expected'];
        $diff = $closedSummary['difference'];

        $this->auditLog('CLOSE_SHIFT', 'cash_shifts', (int)$activeShift['id'], ['expected' => $expected], ['actual' => $actualCash, 'diff' => $diff], "Menutup shift kasir #{$activeShift['id']} (Selisih: Rp " . number_format($diff, 0) . ")");

        $diffMsg = $diff === 0.0 ? "Kas seimbang (tidak ada selisih)." : ($diff > 0 ? "Terdapat kelebihan kas sebesar Rp " . number_format($diff, 0) : "Terdapat kekurangan kas sebesar Rp " . number_format(abs($diff), 0));
        $this->flash('success', "Shift #{$activeShift['id']} berhasil ditutup. {$diffMsg}");
        $this->redirect('/shifts');
    }
}
