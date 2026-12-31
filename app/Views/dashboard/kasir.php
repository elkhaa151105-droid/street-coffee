<div class="row g-4">
    <div class="col-12 col-lg-8">
        <?php if ($shift): ?>
            <div class="card-featured p-3 p-md-4 mb-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                    <div>
                        <span class="cd-chip bg-white text-primary fw-semibold">
                            <span class="cd-status-dot text-success" aria-hidden="true"></span>
                            Shift Aktif #<?= (int)$shift['id'] ?>
                        </span>
                        <h1 class="h4 fw-semibold text-white mt-2 mb-1">Kasir: <?= $e($shift['user_name'] ?? $authUser['name']) ?></h1>
                        <p class="featured-muted small mb-0">Dibuka pada: <?= $formatDate($shift['start_time']) ?></p>
                    </div>
                    <a href="/pos" class="btn btn-ink-pill px-4">
                        <i class="bi bi-cart-fill" aria-hidden="true"></i> Buka Kasir / POS
                    </a>
                </div>

                <div class="row g-2 g-sm-3 mt-1">
                    <div class="col-6 col-sm-3">
                        <div class="featured-well p-3 h-100">
                            <span class="featured-muted small d-block mb-1">Modal Awal</span>
                            <span class="fw-semibold text-white fs-6 tabular-nums"><?= $formatRupiah($shift['opening_cash']) ?></span>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="featured-well p-3 h-100">
                            <span class="featured-muted small d-block mb-1">Tunai</span>
                            <span class="fw-semibold text-white fs-6 tabular-nums"><?= $formatRupiah($shift['cash_sales']) ?></span>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="featured-well p-3 h-100">
                            <span class="featured-muted small d-block mb-1">QRIS</span>
                            <span class="fw-semibold text-white fs-6 tabular-nums"><?= $formatRupiah($shift['qris_sales']) ?></span>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="featured-well p-3 h-100">
                            <span class="featured-muted small d-block mb-1">Kas di Laci</span>
                            <span class="fw-semibold text-white fs-6 tabular-nums"><?= $formatRupiah($shift['expected_cash']) ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 d-flex flex-wrap gap-2" style="border-top: 1px solid var(--cd-hairline-on-sky);">
                    <a href="/shifts/close" class="btn btn-outline-coffee">
                        <i class="bi bi-lock-fill" aria-hidden="true"></i> Tutup Shift Sekarang
                    </a>
                    <a href="/expenses" class="btn btn-outline-coffee">
                        <i class="bi bi-cash" aria-hidden="true"></i> Catat Pengeluaran Laci
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="card card-coffee p-4 mb-4 text-center">
                <div class="kpi-icon-box mx-auto mb-3 cd-chip-warning" style="width: 48px; height: 48px;">
                    <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                </div>
                <h1 class="h4 fw-semibold text-dark mb-2">Shift Kas Belum Dibuka</h1>
                <p class="text-muted mx-auto mb-4" style="max-width: 460px;">Untuk melayani transaksi penjualan kasir, buka shift terlebih dahulu dan catat modal kas awal di laci.</p>
                <div>
                    <a href="/shifts/open" class="btn btn-coffee px-4">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Buka Shift Baru Sekarang
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Transaksi Terakhir Shift Ini -->
        <div class="card card-coffee p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                <h2 class="h5 fw-semibold text-dark mb-0">Transaksi Shift Saat Ini</h2>
                <?php if ($shift): ?>
                    <a href="/pos" class="small fw-medium text-decoration-none">Buka POS</a>
                <?php endif; ?>
            </div>
            <?php if (empty($recentSales)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-receipt fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
                    <p class="mb-3">Belum ada transaksi pada shift ini.</p>
                    <?php if ($shift): ?>
                        <a href="/pos" class="btn btn-outline-coffee btn-sm">Mulai Transaksi di POS</a>
                    <?php else: ?>
                        <a href="/shifts/open" class="btn btn-outline-coffee btn-sm">Buka Shift Terlebih Dahulu</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-mobile-cards">
                        <thead>
                            <tr>
                                <th>No. Struk</th>
                                <th>Waktu</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentSales as $sale): ?>
                                <tr>
                                    <td class="fw-semibold font-monospace text-nowrap"><?= $e($sale['sale_number']) ?></td>
                                    <td class="small text-muted text-nowrap tabular-nums"><?= date('H:i', strtotime($sale['created_at'])) ?></td>
                                    <td>
                                        <span class="cd-chip <?= $sale['payment_method'] === 'cash' ? 'cd-chip-success' : 'cd-chip-tint' ?> text-uppercase">
                                            <?= $e($sale['payment_method']) ?>
                                        </span>
                                    </td>
                                    <td class="fw-semibold text-nowrap tabular-nums"><?= $formatRupiah($sale['total_amount']) ?></td>
                                    <td>
                                        <span class="cd-chip <?= $sale['payment_status'] === 'paid' ? 'cd-chip-success' : 'cd-chip-error' ?>">
                                            <?= $sale['payment_status'] === 'paid' ? 'Lunas' : $e($sale['payment_status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="/receipt/<?= $sale['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-icon-target" aria-label="Cetak struk <?= $e($sale['sale_number']) ?>" title="Cetak struk">
                                            <i class="bi bi-printer" aria-hidden="true"></i>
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

    <!-- Right Side Quick Info -->
    <div class="col-12 col-lg-4">
        <div class="card card-coffee p-3 p-md-4 mb-4">
            <h2 class="h5 fw-semibold text-dark mb-3">Menu Kasir Cepat</h2>
            <div class="d-grid gap-2">
                <a href="/pos" class="btn btn-coffee justify-content-start px-3">
                    <i class="bi bi-cart-plus fs-5" aria-hidden="true"></i> Kasir Point of Sale
                </a>
                <a href="/shifts" class="btn btn-outline-coffee justify-content-start px-3">
                    <i class="bi bi-clock-history fs-5" aria-hidden="true"></i> Riwayat Shift
                </a>
                <a href="/expenses" class="btn btn-outline-coffee justify-content-start px-3">
                    <i class="bi bi-cash-stack fs-5" aria-hidden="true"></i> Catat Biaya Operasional
                </a>
            </div>
        </div>

        <div class="card card-coffee p-3 p-md-4 bg-coffee-cream border-0">
            <h2 class="h6 fw-semibold text-dark mb-2">
                <i class="bi bi-shield-check me-1 text-primary" aria-hidden="true"></i> Panduan Kasir
            </h2>
            <ul class="small text-muted ps-3 mb-0">
                <li class="mb-2">Pastikan uang tunai dihitung teliti sebelum memasukkan modal awal.</li>
                <li class="mb-2">Untuk pembayaran QRIS, pastikan pelanggan telah menunjukkan bukti sukses dan catat kode referensinya.</li>
                <li>Saat tutup shift, hitung seluruh kas fisik dan input apa adanya agar selisih tercatat transparan.</li>
            </ul>
        </div>
    </div>
</div>
