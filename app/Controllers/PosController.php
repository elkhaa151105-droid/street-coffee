<?php
// app/Controllers/PosController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\Shift;
use App\Services\SaleService;
use Exception;

class PosController extends Controller
{
    public function index(Request $request): void
    {
        $activeShift = Shift::getActiveShift();
        if (!$activeShift) {
            $this->flash('warning', 'Anda harus membuka shift kas terlebih dahulu sebelum melayani transaksi.');
            $this->redirect('/shifts/open');
            return;
        }

        $catModel = new Category();
        $categories = $catModel->allActive();

        $prodModel = new Product();
        $products = $prodModel->allAvailableForPos();

        // Load variants for each product
        $prodVariantModel = new \App\Models\ProductVariant();
        foreach ($products as &$p) {
            $p['variants'] = $prodVariantModel->getByProductId((int)$p['id']);
        }
        unset($p);

        $storeSettings = [
            'store_name' => Setting::get('store_name', 'Street Coffee'),
            'store_address' => Setting::get('store_address', 'Jl. Malioboro No. 45, Yogyakarta'),
            'qris_account_name' => Setting::get('qris_account_name', 'STREET COFFEE KASIR 01'),
            'qris_nmid' => Setting::get('qris_nmid', 'ID1020030040050'),
            'paper_size' => Setting::get('paper_size', '58mm'),
        ];

        $this->render('pos.index', [
            'title' => 'Point of Sale (POS)',
            'categories' => $categories,
            'products' => $products,
            'shift' => $activeShift,
            'settings' => $storeSettings,
        ]);
    }

    public function checkout(Request $request): void
    {
        try {
            $saleService = new SaleService();
            $payload = $request->all();
            
            $sale = $saleService->createSale($payload, Auth::id());
            $this->auditLog('SALE', 'sales', (int)$sale['id'], null, ['sale_number' => $sale['sale_number'], 'total' => $sale['total_amount']], "Transaksi kasir {$sale['sale_number']}");

            $this->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses.',
                'sale' => $sale,
                'receipt_url' => "/receipt/{$sale['id']}",
            ]);
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function receipt(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $saleModel = new Sale();
        $sale = $saleModel->findWithDetails($id);

        if (!$sale) {
            $this->flash('error', 'Data struk tidak ditemukan.');
            $this->redirect('/pos');
            return;
        }

        $storeSettings = [
            'store_name' => Setting::get('store_name', 'Street Coffee'),
            'store_tagline' => Setting::get('store_tagline', 'Artisanal Coffee On The Go'),
            'store_address' => Setting::get('store_address', 'Jl. Malioboro No. 45, Yogyakarta'),
            'store_phone' => Setting::get('store_phone', '0812-3456-7890'),
            'receipt_footer' => Setting::get('receipt_footer', 'Terima kasih atas kunjungan Anda! Ikuti Instagram @streetcoffee.id'),
            'paper_size' => Setting::get('paper_size', '58mm'),
        ];

        $this->render('pos.receipt', [
            'title' => 'Struk #' . $sale['sale_number'],
            'sale' => $sale,
            'settings' => $storeSettings,
        ], 'none');
    }

    public function voidTransaction(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $reason = trim((string)$request->post('reason', 'Pembatalan transaksi oleh kasir/owner'));

        try {
            $saleService = new SaleService();
            $saleService->voidSale($id, $reason, Auth::id());
            $this->auditLog('VOID_SALE', 'sales', $id, null, null, "Void transaksi ID {$id}: {$reason}");
            $this->flash('success', "Transaksi penjualan berhasil dibatalkan dan stok dikembalikan.");
        } catch (Exception $e) {
            $this->flash('error', "Gagal membatalkan transaksi: " . $e->getMessage());
        }

        $this->redirect($request->safeReferer('/reports/sales'));
    }
}
