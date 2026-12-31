<?php
// app/Controllers/DashboardController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Shift;

class DashboardController extends Controller
{
    public function index(Request $request): void
    {
        if (Auth::isKasir()) {
            $this->showKasirDashboard($request);
            return;
        }

        $this->showOwnerDashboard($request);
    }

    private function showKasirDashboard(Request $request): void
    {
        $activeShift = Shift::getActiveShift();
        $recentSales = [];

        if ($activeShift) {
            $saleModel = new Sale();
            $recentSales = $saleModel->allSales(['shift_id' => $activeShift['id']], 10);
        }

        $this->render('dashboard.kasir', [
            'title' => 'Dashboard Kasir',
            'shift' => $activeShift,
            'recentSales' => $recentSales,
        ]);
    }

    private function showOwnerDashboard(Request $request): void
    {
        $startDate = $request->get('start_date', date('Y-m-d'));
        $endDate = $request->get('end_date', date('Y-m-d'));

        $db = Database::getConnection();

        // 1. Sales Metrics
        $salesStmt = $db->prepare("
            SELECT 
                COUNT(*) AS total_transactions,
                COALESCE(SUM(total_amount), 0.00) AS total_revenue,
                COALESCE(SUM(total_cost_hpp), 0.00) AS total_hpp,
                COALESCE(AVG(total_amount), 0.00) AS avg_basket
            FROM `sales`
            WHERE DATE(created_at) >= :start AND DATE(created_at) <= :end
              AND payment_status = 'paid'
        ");
        $salesStmt->execute(['start' => $startDate, 'end' => $endDate]);
        $salesData = $salesStmt->fetch();

        $revenue = (float)$salesData['total_revenue'];
        $hpp = (float)$salesData['total_hpp'];
        $grossProfit = $revenue - $hpp;

        // 2. Operational Expenses
        $expStmt = $db->prepare("
            SELECT COALESCE(SUM(amount), 0.00)
            FROM `expenses`
            WHERE expense_date >= :start AND expense_date <= :end
        ");
        $expStmt->execute(['start' => $startDate, 'end' => $endDate]);
        $totalExpenses = (float)$expStmt->fetchColumn();

        // 3. Purchases in period
        $purStmt = $db->prepare("
            SELECT COALESCE(SUM(total_amount), 0.00)
            FROM `purchases`
            WHERE purchase_date >= :start AND purchase_date <= :end AND status = 'received'
        ");
        $purStmt->execute(['start' => $startDate, 'end' => $endDate]);
        $totalPurchases = (float)$purStmt->fetchColumn();

        $netProfit = $grossProfit - $totalExpenses;

        // 4. Products & Stock Alerts (ingredients + packaged retail items)
        $ingModel = new Ingredient();
        $lowStockItems = $ingModel->getLowStock();

        $prodModel = new Product();
        $lowStockPackaged = $prodModel->getLowStockPackaged();
        foreach ($lowStockPackaged as $pp) {
            $lowStockItems[] = [
                'name' => $pp['name'],
                'category' => 'Kemasan: ' . $pp['category_name'],
                'stock_balance' => (float)$pp['packaged_stock'],
                'min_stock' => (float)$pp['packaged_min_stock'],
                'unit' => 'unit',
            ];
        }
        $lowStockCount = $ingModel->countLowStock() + count($lowStockPackaged);
        $prodCount = count($prodModel->allWithCategory());

        // 5. Sales Trend for the last 7 days
        $trendStmt = $db->prepare("
            SELECT DATE(created_at) AS sale_date, COALESCE(SUM(total_amount), 0.00) AS daily_revenue
            FROM `sales`
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND payment_status = 'paid'
            GROUP BY DATE(created_at)
            ORDER BY sale_date ASC
        ");
        $trendStmt->execute();
        $trendData = $trendStmt->fetchAll();

        // 6. Top Selling Menu Items
        $topStmt = $db->prepare("
            SELECT si.product_name, SUM(si.quantity) AS total_sold, SUM(si.subtotal) AS total_sales
            FROM `sale_items` si
            JOIN `sales` s ON s.id = si.sale_id
            WHERE DATE(s.created_at) >= :start AND DATE(s.created_at) <= :end AND s.payment_status = 'paid'
            GROUP BY si.product_name
            ORDER BY total_sold DESC
            LIMIT 5
        ");
        $topStmt->execute(['start' => $startDate, 'end' => $endDate]);
        $topProducts = $topStmt->fetchAll();

        // 7. Payment Methods Distribution
        $pmStmt = $db->prepare("
            SELECT payment_method, COUNT(*) AS trx_count, SUM(total_amount) AS total_amount
            FROM `sales`
            WHERE DATE(created_at) >= :start AND DATE(created_at) <= :end AND payment_status = 'paid'
            GROUP BY payment_method
        ");
        $pmStmt->execute(['start' => $startDate, 'end' => $endDate]);
        $paymentMethods = $pmStmt->fetchAll();

        $this->render('dashboard.owner', [
            'title' => 'Dashboard Owner & Laporan Bisnis',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'salesData' => $salesData,
            'revenue' => $revenue,
            'hpp' => $hpp,
            'grossProfit' => $grossProfit,
            'totalExpenses' => $totalExpenses,
            'totalPurchases' => $totalPurchases,
            'netProfit' => $netProfit,
            'lowStockCount' => $lowStockCount,
            'lowStockItems' => $lowStockItems,
            'prodCount' => $prodCount,
            'trendData' => $trendData,
            'topProducts' => $topProducts,
            'paymentMethods' => $paymentMethods,
        ]);
    }
}
