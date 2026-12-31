<?php
// app/Controllers/ReportsController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Sale;

class ReportsController extends Controller
{
    /**
     * Neutralize spreadsheet formula triggers (CWE-1236) on string CSV cells.
     */
    private function sanitizeCsvCell(mixed $value): string|int|float
    {
        if (is_int($value) || is_float($value)) {
            return $value;
        }

        $str = (string)($value ?? '');
        if ($str === '' || is_numeric($str)) {
            return $str;
        }

        if (preg_match('/^[=+\-@\t\r]/', $str)) {
            return "'" . $str;
        }

        return $str;
    }

    /**
     * Write a sanitized row to a CSV output stream.
     *
     * @param resource $handle
     */
    private function writeCsvRow($handle, array $cells): void
    {
        fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], $cells));
    }

    private function safeFilenamePart(string $val, string $fallback): string
    {
        $clean = preg_replace('/[^A-Za-z0-9_-]/', '', $val);
        return $clean !== '' ? $clean : $fallback;
    }

    public function sales(Request $request): void
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        $paymentMethod = $request->get('payment_method');
        $status = $request->get('status');

        $filters = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_method' => $paymentMethod,
            'status' => $status,
        ];

        $saleModel = new Sale();
        $sales = $saleModel->allSales($filters, 200);
        $summary = $saleModel->summarizePaidSales($filters);

        $this->render('reports.sales', [
            'title' => 'Laporan Penjualan',
            'sales' => $sales,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'paymentMethod' => $paymentMethod,
            'status' => $status,
            'totalRevenue' => $summary['total_revenue'],
            'totalDiscount' => $summary['total_discount'],
            'totalPaidTrx' => $summary['total_paid_trx'],
            'avgBasket' => $summary['avg_basket'],
        ]);
    }

    public function exportSalesCsv(Request $request): void
    {
        $startDate = (string)$request->get('start_date', date('Y-m-01'));
        $endDate = (string)$request->get('end_date', date('Y-m-d'));
        $paymentMethod = $request->get('payment_method');
        $status = $request->get('status');

        $saleModel = new Sale();
        $sales = $saleModel->allSales([
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_method' => $paymentMethod,
            'status' => $status,
        ], 10000);

        $safeStart = $this->safeFilenamePart($startDate, date('Y-m-01'));
        $safeEnd = $this->safeFilenamePart($endDate, date('Y-m-d'));

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_Penjualan_' . $safeStart . '_sd_' . $safeEnd . '.csv');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $this->writeCsvRow($out, ['No Struk', 'Tanggal & Waktu', 'Kasir', 'Pelanggan', 'Metode Bayar', 'Status', 'Subtotal (Rp)', 'Diskon (Rp)', 'Total Bayar (Rp)', 'HPP Resep (Rp)']);

        foreach ($sales as $s) {
            $this->writeCsvRow($out, [
                $s['sale_number'],
                $s['created_at'],
                $s['cashier_name'],
                $s['customer_name'],
                strtoupper($s['payment_method']),
                $s['payment_status'],
                $s['subtotal'],
                $s['discount_amount'],
                $s['total_amount'],
                $s['total_cost_hpp'],
            ]);
        }

        fclose($out);
        exit;
    }

    public function inventory(Request $request): void
    {
        $ingModel = new Ingredient();
        $ingredients = $ingModel->allActive();

        $prodModel = new Product();
        $allProducts = $prodModel->allWithCategory();
        $packaged = array_filter($allProducts, fn($p) => $p['product_type'] === 'packaged');

        $this->render('reports.inventory', [
            'title' => 'Laporan Persediaan & Valuasi Stok',
            'ingredients' => $ingredients,
            'packaged' => $packaged,
        ]);
    }

    public function exportInventoryCsv(Request $request): void
    {
        $ingModel = new Ingredient();
        $ingredients = $ingModel->allActive();

        $prodModel = new Product();
        $packaged = array_filter($prodModel->allWithCategory(), fn($p) => $p['product_type'] === 'packaged');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_Stok_Bahan_' . date('Ymd') . '.csv');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $this->writeCsvRow($out, ['Tipe', 'Kode / SKU', 'Nama Item', 'Kategori', 'Satuan', 'Saldo Stok', 'Batas Minimum', 'HPP Satuan (Rp)', 'Valuasi Aset (Rp)', 'Status']);

        foreach ($ingredients as $ing) {
            $isLow = (float)$ing['stock_balance'] <= (float)$ing['min_stock'];
            $val = (float)$ing['stock_balance'] * (float)$ing['unit_cost'];
            $this->writeCsvRow($out, [
                'Bahan Baku',
                $ing['code'],
                $ing['name'],
                $ing['category'],
                $ing['unit'],
                $ing['stock_balance'],
                $ing['min_stock'],
                $ing['unit_cost'],
                $val,
                $isLow ? 'Stok Kritis / Menipis' : 'Aman',
            ]);
        }

        foreach ($packaged as $pp) {
            $isLow = (float)$pp['packaged_stock'] <= (float)$pp['packaged_min_stock'];
            $val = (float)$pp['packaged_stock'] * (float)$pp['packaged_unit_cost'];
            $this->writeCsvRow($out, [
                'Produk Kemasan',
                $pp['sku'],
                $pp['name'],
                $pp['category_name'],
                'pcs',
                $pp['packaged_stock'],
                $pp['packaged_min_stock'],
                $pp['packaged_unit_cost'],
                $val,
                $isLow ? 'Stok Kritis / Menipis' : 'Aman',
            ]);
        }

        fclose($out);
        exit;
    }

    public function finance(Request $request): void
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-d'));

        $db = Database::getConnection();

        $stmtSales = $db->prepare("
            SELECT
                COUNT(*) AS total_trx,
                COALESCE(SUM(subtotal), 0.00) AS gross_sales,
                COALESCE(SUM(discount_amount), 0.00) AS total_discount,
                COALESCE(SUM(total_amount), 0.00) AS net_sales,
                COALESCE(SUM(total_cost_hpp), 0.00) AS total_hpp
            FROM `sales`
            WHERE DATE(created_at) >= :start AND DATE(created_at) <= :end
              AND payment_status = 'paid'
        ");
        $stmtSales->execute(['start' => $startDate, 'end' => $endDate]);
        $finSales = $stmtSales->fetch();

        $netSales = (float)$finSales['net_sales'];
        $cogsHpp = (float)$finSales['total_hpp'];
        $grossProfit = $netSales - $cogsHpp;

        $stmtExp = $db->prepare("
            SELECT category, COUNT(*) AS count_exp, COALESCE(SUM(amount), 0.00) AS total_category
            FROM `expenses`
            WHERE expense_date >= :start AND expense_date <= :end
            GROUP BY category
            ORDER BY total_category DESC
        ");
        $stmtExp->execute(['start' => $startDate, 'end' => $endDate]);
        $expenseCategories = $stmtExp->fetchAll();

        $totalExpenses = 0.0;
        foreach ($expenseCategories as $ec) {
            $totalExpenses += (float)$ec['total_category'];
        }

        $estimatedNetProfit = $grossProfit - $totalExpenses;

        $stmtPur = $db->prepare("
            SELECT COALESCE(SUM(total_amount), 0.00) AS total_purchase
            FROM `purchases`
            WHERE purchase_date >= :start AND purchase_date <= :end AND status = 'received'
        ");
        $stmtPur->execute(['start' => $startDate, 'end' => $endDate]);
        $totalPurchases = (float)$stmtPur->fetchColumn();

        $this->render('reports.finance', [
            'title' => 'Laporan Laba Rugi & Keuangan Kedai',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'finSales' => $finSales,
            'netSales' => $netSales,
            'cogsHpp' => $cogsHpp,
            'grossProfit' => $grossProfit,
            'expenseCategories' => $expenseCategories,
            'totalExpenses' => $totalExpenses,
            'estimatedNetProfit' => $estimatedNetProfit,
            'totalPurchases' => $totalPurchases,
        ]);
    }

    public function exportFinanceCsv(Request $request): void
    {
        $startDate = (string)$request->get('start_date', date('Y-m-01'));
        $endDate = (string)$request->get('end_date', date('Y-m-d'));

        $db = Database::getConnection();

        $stmtSales = $db->prepare("
            SELECT
                COALESCE(SUM(total_amount), 0.00) AS net_sales,
                COALESCE(SUM(total_cost_hpp), 0.00) AS total_hpp
            FROM `sales`
            WHERE DATE(created_at) >= :start AND DATE(created_at) <= :end AND payment_status = 'paid'
        ");
        $stmtSales->execute(['start' => $startDate, 'end' => $endDate]);
        $finSales = $stmtSales->fetch();

        $netSales = (float)$finSales['net_sales'];
        $cogsHpp = (float)$finSales['total_hpp'];
        $grossProfit = $netSales - $cogsHpp;

        $stmtExp = $db->prepare("SELECT category, SUM(amount) AS total FROM `expenses` WHERE expense_date >= :start AND expense_date <= :end GROUP BY category");
        $stmtExp->execute(['start' => $startDate, 'end' => $endDate]);
        $expenses = $stmtExp->fetchAll();

        $totalExp = 0.0;
        foreach ($expenses as $e) {
            $totalExp += (float)$e['total'];
        }
        $netProfit = $grossProfit - $totalExp;

        $safeStart = $this->safeFilenamePart($startDate, date('Y-m-01'));
        $safeEnd = $this->safeFilenamePart($endDate, date('Y-m-d'));

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_Laba_Rugi_' . $safeStart . '_sd_' . $safeEnd . '.csv');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $this->writeCsvRow($out, ['Komponen Laba Rugi', 'Nominal (Rp)']);
        $this->writeCsvRow($out, ['Penjualan Bersih (Net Revenue)', $netSales]);
        $this->writeCsvRow($out, ['Harga Pokok Produksi (HPP Resep Terjual)', $cogsHpp]);
        $this->writeCsvRow($out, ['LABA KOTOR (Gross Profit)', $grossProfit]);
        $this->writeCsvRow($out, ['BEBAN OPERASIONAL', '']);
        foreach ($expenses as $ex) {
            $this->writeCsvRow($out, ['Beban: ' . $ex['category'], $ex['total']]);
        }
        $this->writeCsvRow($out, ['Total Beban Operasional', $totalExp]);
        $this->writeCsvRow($out, ['ESTIMASI LABA BERSIH (Net Profit)', $netProfit]);

        fclose($out);
        exit;
    }
}
