<?php
// app/Controllers/SettingController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index(Request $request): void
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'Street Coffee'),
            'store_tagline' => Setting::get('store_tagline', 'Artisanal Coffee On The Go'),
            'store_address' => Setting::get('store_address', 'Jl. Malioboro No. 45, Yogyakarta'),
            'store_phone' => Setting::get('store_phone', '0812-3456-7890'),
            'receipt_footer' => Setting::get('receipt_footer', 'Terima kasih atas kunjungan Anda! Ikuti Instagram @streetcoffee.id'),
            'qris_account_name' => Setting::get('qris_account_name', 'STREET COFFEE KASIR 01'),
            'qris_nmid' => Setting::get('qris_nmid', 'ID1020030040050'),
            'paper_size' => Setting::get('paper_size', '58mm'),
        ];

        $this->render('settings.index', [
            'title' => 'Konfigurasi Toko & Perangkat Kasir',
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): void
    {
        $keys = [
            'store_name', 'store_tagline', 'store_address', 'store_phone',
            'receipt_footer', 'qris_account_name', 'qris_nmid', 'paper_size',
        ];

        foreach ($keys as $k) {
            $val = $request->post($k);
            if ($val !== null) {
                Setting::set($k, trim((string)$val));
            }
        }

        $this->auditLog('UPDATE_SETTINGS', 'settings', null, null, null, 'Memperbarui konfigurasi toko');
        $this->flash('success', 'Konfigurasi toko dan struk kasir berhasil diperbarui.');
        $this->redirect('/settings');
    }
}
