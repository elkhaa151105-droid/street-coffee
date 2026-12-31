<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Laporan Laba Rugi & Keuangan Kedai</h4>
        <p class="text-muted small mb-0">Analisis kinerja finansial bersih kedai kopi Street Coffee pada periode akuntansi terpilih.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/reports/finance/export-csv?start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Laporan CSV
        </a>
    </div>
</div>

<!-- Filter Tanggal -->
<div class="card card-coffee p-3 mb-4">
    <form method="GET" action="/reports/finance" class="row g-2 align-items-end">
        <div class="col-6 col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="<?= $e($startDate) ?>">
        </div>
        <div class="col-6 col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="<?= $e($endDate) ?>">
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-coffee flex-grow-1">Terapkan Filter</button>
            <a href="/reports/finance" class="btn btn-sm btn-outline-secondary">Reset Bulan Ini</a>
        </div>
    </form>
</div>

<!-- Main Income Statement Card -->
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card card-coffee p-4 mb-4">
            <div class="text-center pb-3 border-bottom mb-4">
                <h5 class="fw-bold text-dark mb-1">LAPORAN LABA RUGI (INCOME STATEMENT)</h5>
                <span class="text-muted small">Periode: <?= $formatDate($startDate, false) ?> s/d <?= $formatDate($endDate, false) ?></span>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <!-- 1. Revenue -->
                        <tr class="table-light">
                            <th colspan="2" class="fw-bold text-dark fs-6">1. PENDAPATAN PENJUALAN</th>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Penjualan Kotor (Gross Sales)</td>
                            <td class="text-end fw-semibold text-dark"><?= $formatRupiah($finSales['gross_sales']) ?></td>
                        </tr>
                        <?php if ((float)$finSales['total_discount'] > 0): ?>
                            <tr>
                                <td class="ps-4 text-muted">Potongan Diskon Penjualan</td>
                                <td class="text-end text-danger">-<?= $formatRupiah($finSales['total_discount']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr class="border-bottom">
                            <td class="ps-4 fw-bold text-dark">Total Penjualan Bersih (Net Sales)</td>
                            <td class="text-end fw-bold text-primary fs-6"><?= $formatRupiah($netSales) ?></td>
                        </tr>

                        <!-- 2. COGS / HPP -->
                        <tr class="table-light">
                            <th colspan="2" class="fw-bold text-dark fs-6 pt-3">2. HARGA POKOK PENJUALAN (HPP RESEP)</th>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">HPP Bahan Baku & Kemasan Terkonsumsi</td>
                            <td class="text-end text-muted">-<?= $formatRupiah($cogsHpp) ?></td>
                        </tr>
                        <tr class="border-bottom bg-light">
                            <td class="ps-4 fw-bold text-dark py-2">LABA KOTOR (GROSS PROFIT)</td>
                            <td class="text-end fw-bold text-success fs-5 py-2"><?= $formatRupiah($grossProfit) ?></td>
                        </tr>

                        <!-- 3. Operational Expenses -->
                        <tr class="table-light">
                            <th colspan="2" class="fw-bold text-dark fs-6 pt-3">3. BIAYA OPERASIONAL (OPERATIONAL EXPENSES)</th>
                        </tr>
                        <?php if (empty($expenseCategories)): ?>
                            <tr>
                                <td class="ps-4 text-muted small fst-italic">Tidak ada pengeluaran operasional pada periode ini.</td>
                                <td class="text-end text-muted">Rp 0</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($expenseCategories as $ec): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?= $e($ec['category']) ?> (<?= $ec['count_exp'] ?> catatan)</td>
                                    <td class="text-end text-danger">-<?= $formatRupiah($ec['total_category']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <tr class="border-bottom">
                            <td class="ps-4 fw-bold text-dark">Total Biaya Operasional</td>
                            <td class="text-end fw-bold text-danger fs-6">-<?= $formatRupiah($totalExpenses) ?></td>
                        </tr>

                        <!-- 4. Net Profit -->
                        <tr class="<?= $estimatedNetProfit >= 0 ? 'bg-success-subtle' : 'bg-danger-subtle' ?>">
                            <td class="fw-bold fs-5 py-3 ps-3">
                                <i class="bi bi-wallet2 me-2"></i> ESTIMASI LABA BERSIH (NET PROFIT)
                            </td>
                            <td class="text-end fw-bold fs-4 py-3 pe-3 <?= $estimatedNetProfit >= 0 ? 'text-success' : 'text-danger' ?>">
                                <?= $formatRupiah($estimatedNetProfit) ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Notes & Explanations -->
            <div class="mt-4 pt-3 border-top">
                <div class="alert alert-light border small text-muted mb-0">
                    <h6 class="fw-bold text-dark small mb-1"><i class="bi bi-info-circle me-1 text-primary"></i> Penjelasan Batasan & Definisi Akuntansi:</h6>
                    <ul class="ps-3 mb-0">
                        <li><strong>HPP Penjualan:</strong> Dihitung murni dari snapshot resep bahan baku dan kemasan yang benar-benar dikonsumsi dalam transaksi penjualan lunas.</li>
                        <li><strong>Pembelian Bahan Diterima (Rp <?= number_format($totalPurchases, 0, ',', '.') ?>):</strong> Dicatat sebagai aset persediaan (inventory), bukan beban HPP langsung pada hari pembelian.</li>
                        <li><strong>Laba Bersih:</strong> Estimasi sebelum pajak penghasilan usaha (PB1/PPh final) dan amortisasi peralatan mesin espresso.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
