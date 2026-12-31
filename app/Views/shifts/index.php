<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Shift Kasir & Rekonsiliasi Kas</h4>
        <p class="text-muted small mb-0">Kelola pembukaan modal awal, pencatatan transaksi shift, dan rekonsiliasi uang fisik laci kas.</p>
    </div>
    <?php if (!$activeShift): ?>
        <a href="/shifts/open" class="btn btn-coffee">
            <i class="bi bi-box-arrow-in-right me-1"></i> Buka Shift Baru
        </a>
    <?php else: ?>
        <a href="/shifts/close" class="btn btn-outline-danger">
            <i class="bi bi-lock-fill me-1"></i> Tutup Shift Aktif (#<?= $activeShift['id'] ?>)
        </a>
    <?php endif; ?>
</div>

<!-- Active Shift Highlight -->
<?php if ($activeShift): ?>
    <div class="card card-coffee p-3 p-md-4 mb-4 accent-success">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <span class="badge bg-success-subtle text-success fw-bold px-3 py-1">SHIFT AKTIF #<?= $activeShift['id'] ?></span>
                <h5 class="fw-bold text-dark mt-2 mb-0">Kasir: <?= $e($activeShift['user_name']) ?></h5>
                <span class="text-muted small">Waktu Buka: <?= $formatDate($activeShift['start_time']) ?></span>
            </div>
            <a href="/pos" class="btn btn-coffee">
                <i class="bi bi-cart3 me-1"></i> Masuk Layar Kasir
            </a>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="bg-light p-3 rounded-3 text-center">
                    <span class="text-muted small d-block">Modal Kas Awal</span>
                    <span class="fw-bold text-dark fs-6"><?= $formatRupiah($activeShift['opening_cash']) ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-light p-3 rounded-3 text-center">
                    <span class="text-muted small d-block">Penjualan Tunai</span>
                    <span class="fw-bold text-success fs-6"><?= $formatRupiah($activeShift['cash_sales']) ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-light p-3 rounded-3 text-center">
                    <span class="text-muted small d-block">Penjualan QRIS</span>
                    <span class="fw-bold text-primary fs-6"><?= $formatRupiah($activeShift['qris_sales']) ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-light p-3 rounded-3 text-center">
                    <span class="text-muted small d-block">Kas Diharapkan di Laci</span>
                    <span class="fw-bold text-coffee-brown fs-6"><?= $formatRupiah($activeShift['expected_cash']) ?></span>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Shift History Table -->
<div class="card card-coffee p-0 overflow-hidden">
    <div class="p-3 bg-light border-bottom">
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-1 text-coffee-brown"></i> Riwayat Shift & Selisih Kas</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light small">
                <tr>
                    <th>#Shift</th>
                    <th>Kasir</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th class="text-end">Modal Awal</th>
                    <th class="text-end">Tunai Masuk</th>
                    <th class="text-end">Kas Diharapkan</th>
                    <th class="text-end">Kas Fisik Aktual</th>
                    <th class="text-center">Selisih</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Belum ada data shift.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($history as $s): ?>
                        <tr>
                            <td class="fw-bold">#<?= $s['id'] ?></td>
                            <td class="fw-semibold text-dark"><?= $e($s['user_name']) ?></td>
                            <td class="small text-muted"><?= $formatDate($s['start_time']) ?></td>
                            <td class="small text-muted"><?= $formatDate($s['end_time']) ?></td>
                            <td class="text-end small"><?= $formatRupiah($s['opening_cash']) ?></td>
                            <td class="text-end fw-semibold text-success small"><?= $formatRupiah($s['cash_sales']) ?></td>
                            <td class="text-end fw-semibold text-dark small"><?= $formatRupiah($s['expected_cash']) ?></td>
                            <td class="text-end fw-bold text-coffee-brown small">
                                <?= $s['actual_cash'] !== null ? $formatRupiah($s['actual_cash']) : '-' ?>
                            </td>
                            <td class="text-center">
                                <?php if ($s['difference'] === null): ?>
                                    <span class="text-muted">-</span>
                                <?php elseif ((float)$s['difference'] === 0.0): ?>
                                    <span class="badge bg-success-subtle text-success">Pas (Rp 0)</span>
                                <?php elseif ((float)$s['difference'] > 0): ?>
                                    <span class="badge bg-info-subtle text-info">+<?= $formatRupiah($s['difference']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger"><?= $formatRupiah($s['difference']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($s['status'] === 'open'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary">Ditutup</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
