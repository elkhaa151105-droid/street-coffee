<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h1 class="h4 fw-semibold text-dark mb-1">Laporan Penjualan &amp; Transaksi</h1>
        <p class="text-muted small mb-0">Rincian seluruh transaksi kasir, metode pembayaran, dan status struk.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/reports/sales/export-csv?start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>&payment_method=<?= urlencode((string)($paymentMethod ?? '')) ?>&status=<?= urlencode((string)($status ?? '')) ?>" class="btn btn-outline-coffee">
            <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> Ekspor CSV
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="card card-coffee p-3 mb-4">
    <form method="GET" action="/reports/sales" class="row g-2 align-items-end">
        <div class="col-6 col-md-3">
            <label for="salesStartDate" class="form-label small fw-medium text-muted mb-1">Dari Tanggal</label>
            <input type="date" id="salesStartDate" name="start_date" class="form-control form-control-sm" value="<?= $e($startDate) ?>">
        </div>
        <div class="col-6 col-md-3">
            <label for="salesEndDate" class="form-label small fw-medium text-muted mb-1">Sampai Tanggal</label>
            <input type="date" id="salesEndDate" name="end_date" class="form-control form-control-sm" value="<?= $e($endDate) ?>">
        </div>
        <div class="col-6 col-md-2">
            <label for="salesPaymentMethod" class="form-label small fw-medium text-muted mb-1">Metode Bayar</label>
            <select id="salesPaymentMethod" name="payment_method" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="cash" <?= ($paymentMethod ?? '') === 'cash' ? 'selected' : '' ?>>Tunai</option>
                <option value="qris" <?= ($paymentMethod ?? '') === 'qris' ? 'selected' : '' ?>>QRIS</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label for="salesStatus" class="form-label small fw-medium text-muted mb-1">Status</label>
            <select id="salesStatus" name="status" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="paid" <?= ($status ?? '') === 'paid' ? 'selected' : '' ?>>Lunas</option>
                <option value="cancelled" <?= ($status ?? '') === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-coffee flex-grow-1">Filter</button>
            <a href="/reports/sales" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Total Omzet Bersih</span>
            <h2 class="h4 fw-semibold text-success mt-1 mb-0 tabular-nums"><?= $formatRupiah($totalRevenue) ?></h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Transaksi Berhasil</span>
            <h2 class="h4 fw-semibold text-dark mt-1 mb-0 tabular-nums"><?= $totalPaidTrx ?> Transaksi</h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Rata-rata Basket</span>
            <h2 class="h4 fw-semibold text-dark mt-1 mb-0 tabular-nums"><?= $formatRupiah($avgBasket) ?></h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-coffee p-3 h-100">
            <span class="text-muted small d-block">Total Diskon Diberikan</span>
            <h2 class="h4 fw-semibold text-dark mt-1 mb-0 tabular-nums"><?= $formatRupiah($totalDiscount) ?></h2>
        </div>
    </div>
</div>

<!-- Sales Table -->
<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead>
                <tr>
                    <th>No. Struk</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Pelanggan</th>
                    <th class="text-center">Item</th>
                    <th class="text-center">Metode</th>
                    <th class="text-end">Total Bayar</th>
                    <th class="text-center">Status</th>
                    <th class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sales)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <p class="mb-2">Tidak ada transaksi ditemukan pada rentang filter ini.</p>
                            <a href="/reports/sales" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($sales as $s): ?>
                        <tr>
                            <td>
                                <a href="/receipt/<?= $s['id'] ?>" target="_blank" class="fw-semibold text-decoration-none text-primary font-monospace">
                                    <?= $e($s['sale_number']) ?>
                                </a>
                            </td>
                            <td class="small text-muted tabular-nums"><?= $formatDate($s['created_at']) ?></td>
                            <td class="small fw-semibold text-dark"><?= $e($s['cashier_name']) ?></td>
                            <td class="small text-muted"><?= $e($s['customer_name']) ?></td>
                            <td class="text-center"><span class="cd-chip cd-chip-tray tabular-nums"><?= (int)$s['total_items'] ?></span></td>
                            <td class="text-center">
                                <span class="cd-chip <?= $s['payment_method'] === 'cash' ? 'cd-chip-success' : 'cd-chip-tint' ?> text-uppercase">
                                    <?= $e($s['payment_method']) ?>
                                </span>
                            </td>
                            <td class="text-end fw-semibold text-dark tabular-nums"><?= $formatRupiah($s['total_amount']) ?></td>
                            <td class="text-center">
                                <?php if ($s['payment_status'] === 'paid'): ?>
                                    <span class="cd-chip cd-chip-success">Lunas</span>
                                <?php else: ?>
                                    <span class="cd-chip cd-chip-error">Dibatalkan (Void)</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="/receipt/<?= $s['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-icon-target me-1" aria-label="Cetak ulang struk <?= $e($s['sale_number']) ?>" title="Cetak ulang">
                                    <i class="bi bi-printer" aria-hidden="true"></i>
                                </a>
                                <?php if ($s['payment_status'] === 'paid'): ?>
                                    <button type="button" class="btn btn-outline-danger btn-icon-target" data-bs-toggle="modal" data-bs-target="#modalVoid<?= $s['id'] ?>" aria-label="Batalkan transaksi <?= $e($s['sale_number']) ?>" title="Batalkan transaksi">
                                        <i class="bi bi-x-circle" aria-hidden="true"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($sales as $s): ?>
    <?php if ($s['payment_status'] === 'paid'): ?>
        <!-- Modal Void Transaksi -->
        <div class="modal fade" id="modalVoid<?= $s['id'] ?>" tabindex="-1" aria-labelledby="modalVoidTitle<?= $s['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="/pos/void/<?= $s['id'] ?>" method="POST" class="modal-content">
                    <?= $csrfField() ?>
                    <div class="modal-header">
                        <h2 class="modal-title h5 fw-semibold text-danger" id="modalVoidTitle<?= $s['id'] ?>">Batalkan Transaksi (Void)</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning small mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
                            Pembatalan akan mengembalikan stok bahan baku ke gudang secara otomatis dan mencatat koreksi audit.
                        </div>
                        <div class="mb-3">
                            <label for="voidSaleNumber<?= $s['id'] ?>" class="form-label small fw-medium">No. Struk</label>
                            <input type="text" id="voidSaleNumber<?= $s['id'] ?>" class="form-control font-monospace" value="<?= $e($s['sale_number']) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="voidSaleTotal<?= $s['id'] ?>" class="form-label small fw-medium">Total yang Dikembalikan</label>
                            <input type="text" id="voidSaleTotal<?= $s['id'] ?>" class="form-control fw-semibold text-danger tabular-nums" value="<?= $formatRupiah($s['total_amount']) ?>" readonly>
                        </div>
                        <div class="mb-2">
                            <label for="voidReason<?= $s['id'] ?>" class="form-label small fw-medium">Alasan Pembatalan (Wajib)</label>
                            <textarea id="voidReason<?= $s['id'] ?>" name="reason" class="form-control" rows="2" placeholder="Contoh: Salah input pesanan / pelanggan membatalkan pembelian" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-danger btn-sm">Konfirmasi Void &amp; Kembalikan Stok</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
