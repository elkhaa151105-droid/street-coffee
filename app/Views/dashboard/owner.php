<!-- Dashboard Owner -->
<div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center mb-4 gap-3">
    <div>
        <h1 class="h4 fw-semibold text-dark mb-1">Ringkasan Operasional &amp; Keuangan</h1>
        <p class="text-muted small mb-0">Laporan dihitung langsung dari database Street Coffee.</p>
    </div>

    <!-- Filter Tanggal -->
    <form method="GET" action="/dashboard" class="card-coffee p-3 w-100" style="max-width: 560px;">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-sm-4">
                <label for="ownerStartDate" class="form-label small fw-medium text-muted mb-1">Dari Tanggal</label>
                <input type="date" id="ownerStartDate" name="start_date" class="form-control form-control-sm" value="<?= $e($startDate) ?>">
            </div>
            <div class="col-6 col-sm-4">
                <label for="ownerEndDate" class="form-label small fw-medium text-muted mb-1">Sampai Tanggal</label>
                <input type="date" id="ownerEndDate" name="end_date" class="form-control form-control-sm" value="<?= $e($endDate) ?>">
            </div>
            <div class="col-12 col-sm-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-coffee flex-grow-1">
                    <i class="bi bi-funnel" aria-hidden="true"></i> Filter
                </button>
                <a href="/dashboard" class="btn btn-sm btn-outline-secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Primary Financial KPIs -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-coffee kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <span class="text-muted small fw-medium d-block">Omzet Penjualan</span>
                    <h2 class="h3 fw-semibold text-dark my-2 tabular-nums"><?= $formatRupiah($revenue) ?></h2>
                    <span class="small text-muted tabular-nums"><?= (int)$salesData['total_transactions'] ?> transaksi berhasil</span>
                </div>
                <div class="kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-coffee kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <span class="text-muted small fw-medium d-block">HPP Bahan Terjual</span>
                    <h2 class="h3 fw-semibold text-dark my-2 tabular-nums"><?= $formatRupiah($hpp) ?></h2>
                    <span class="small text-muted">Berdasarkan konsumsi resep</span>
                </div>
                <div class="kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-cup-hot"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-coffee kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <span class="text-muted small fw-medium d-block">Laba Kotor</span>
                    <h2 class="h3 fw-semibold text-success my-2 tabular-nums"><?= $formatRupiah($grossProfit) ?></h2>
                    <span class="small text-muted">Omzet dikurangi HPP</span>
                </div>
                <div class="kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-graph-up"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-coffee kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <span class="text-muted small fw-medium d-block">Estimasi Laba Bersih</span>
                    <h2 class="h3 fw-semibold <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?> my-2 tabular-nums"><?= $formatRupiah($netProfit) ?></h2>
                    <span class="small text-muted">Laba kotor dikurangi biaya</span>
                </div>
                <div class="kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Operational Metrics -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Rata-rata Basket</span>
            <h3 class="h5 fw-semibold text-dark mt-1 mb-0 tabular-nums"><?= $formatRupiah($salesData['avg_basket']) ?></h3>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Biaya Operasional</span>
            <h3 class="h5 fw-semibold text-danger mt-1 mb-0 tabular-nums"><?= $formatRupiah($totalExpenses) ?></h3>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Pembelian Bahan</span>
            <h3 class="h5 fw-semibold text-dark mt-1 mb-0 tabular-nums"><?= $formatRupiah($totalPurchases) ?></h3>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Bahan Stok Kritis</span>
            <h3 class="h5 fw-semibold <?= $lowStockCount > 0 ? 'text-danger' : 'text-success' ?> mt-1 mb-0 tabular-nums">
                <?= $lowStockCount ?> Bahan
            </h3>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card card-coffee p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                <h2 class="h5 fw-semibold text-dark mb-0">Tren Omzet 7 Hari Terakhir</h2>
                <span class="cd-chip cd-chip-tray">Harian</span>
            </div>
            <div style="height: 280px;">
                <canvas id="salesTrendChart" aria-label="Grafik tren omzet 7 hari terakhir" role="img"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card card-coffee p-3 p-md-4 h-100">
            <h2 class="h5 fw-semibold text-dark mb-3">Distribusi Metode Pembayaran</h2>
            <div style="height: 220px;" class="d-flex align-items-center justify-content-center">
                <?php if (empty($paymentMethods)): ?>
                    <div class="text-center text-muted small">
                        <i class="bi bi-pie-chart fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                        Belum ada transaksi pembayaran pada periode ini.
                    </div>
                <?php else: ?>
                    <canvas id="paymentMethodChart" aria-label="Grafik distribusi metode pembayaran" role="img"></canvas>
                <?php endif; ?>
            </div>
            <div class="mt-3 pt-2 border-top">
                <?php foreach ($paymentMethods as $pm): ?>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span class="text-capitalize fw-medium"><?= $e($pm['payment_method']) ?> (<?= (int)$pm['trx_count'] ?> trx)</span>
                        <span class="fw-semibold text-dark tabular-nums"><?= $formatRupiah($pm['total_amount']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Top Menus & Low Stock Alerts -->
<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card card-coffee p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                <h2 class="h5 fw-semibold text-dark mb-0">Menu Terlaris (Periode Ini)</h2>
                <a href="/reports/sales" class="small text-decoration-none text-primary fw-medium">Lihat Semua</a>
            </div>

            <?php if (empty($topProducts)): ?>
                <div class="text-center py-4 text-muted small">
                    <p class="mb-2">Belum ada menu yang terjual pada rentang tanggal ini.</p>
                    <a href="/dashboard" class="btn btn-outline-secondary btn-sm">Tampilkan Hari Ini</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-mobile-cards">
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-end">Total Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $idx => $tp): ?>
                                <tr>
                                    <td>
                                        <span class="cd-chip cd-chip-tray me-2 tabular-nums">#<?= $idx + 1 ?></span>
                                        <span class="fw-medium text-dark"><?= $e($tp['product_name']) ?></span>
                                    </td>
                                    <td class="text-center fw-semibold text-primary text-nowrap tabular-nums"><?= (int)$tp['total_sold'] ?> cup</td>
                                    <td class="text-end fw-semibold text-dark text-nowrap tabular-nums"><?= $formatRupiah($tp['total_sales']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card card-coffee p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                <h2 class="h5 fw-semibold text-dark mb-0">Peringatan Stok Menipis</h2>
                <a href="/inventory" class="small text-decoration-none text-primary fw-medium">Kelola Stok</a>
            </div>

            <?php if (empty($lowStockItems)): ?>
                <div class="text-center py-4 text-success small">
                    <i class="bi bi-check-circle-fill fs-3 d-block mb-2" aria-hidden="true"></i>
                    Seluruh saldo bahan baku berada di atas batas aman stok minimum.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-mobile-cards">
                        <thead>
                            <tr>
                                <th>Bahan Baku</th>
                                <th>Sisa Stok</th>
                                <th>Batas Min.</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($lowStockItems, 0, 5) as $ing): ?>
                                <tr>
                                    <td>
                                        <div class="fw-medium text-dark"><?= $e($ing['name']) ?></div>
                                        <span class="text-muted" style="font-size: 0.78rem;"><?= $e($ing['category']) ?></span>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="cd-chip cd-chip-error fw-semibold tabular-nums">
                                            <?= number_format($ing['stock_balance'], 1) ?> <?= $e($ing['unit']) ?>
                                        </span>
                                    </td>
                                    <td class="small text-muted text-nowrap tabular-nums">
                                        <?= number_format($ing['min_stock'], 1) ?> <?= $e($ing['unit']) ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="/purchases/create" class="btn btn-sm btn-outline-coffee text-nowrap" title="Buat PO Pembelian">
                                            <i class="bi bi-bag-plus" aria-hidden="true"></i> Order
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chart.js Scripts Initialization -->
<?php
$chartDates = [];
$chartRevenues = [];
foreach ($trendData as $td) {
    $chartDates[] = date('d M', strtotime($td['sale_date']));
    $chartRevenues[] = (float)$td['daily_revenue'];
}

$pmLabels = [];
$pmCounts = [];
foreach ($paymentMethods as $pm) {
    $pmLabels[] = strtoupper($pm['payment_method']);
    $pmCounts[] = (float)$pm['total_amount'];
}

ob_start();
?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctxTrend = document.getElementById('salesTrendChart');
    if (ctxTrend) {
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: <?= json_encode($chartDates) ?>,
                datasets: [{
                    label: 'Omzet Harian (Rp)',
                    data: <?= json_encode($chartRevenues) ?>,
                    borderColor: '#960B0E',
                    backgroundColor: 'rgba(150, 11, 14, 0.10)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#960B0E',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#5D5355', font: { family: 'Inter', size: 12 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(22, 17, 18, 0.08)' },
                        ticks: {
                            color: '#5D5355',
                            font: { family: 'Inter', size: 12 },
                            callback: function(val) {
                                return 'Rp ' + (val / 1000).toLocaleString('id-ID') + 'k';
                            }
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return 'Omzet: Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }

    const ctxPm = document.getElementById('paymentMethodChart');
    if (ctxPm && <?= count($pmLabels) ?> > 0) {
        new Chart(ctxPm, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($pmLabels) ?>,
                datasets: [{
                    data: <?= json_encode($pmCounts) ?>,
                    backgroundColor: ['#960B0E', '#161112'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#161112', font: { family: 'Inter', size: 12 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.label + ': Rp ' + Number(ctx.parsed).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
<?php
$extraScripts = ob_get_clean();
?>
