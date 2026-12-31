<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Pencatatan Biaya Operasional</h4>
        <p class="text-muted small mb-0">Catat seluruh pengeluaran kedai kopi (listrik, es batu, perlengkapan, dsb) untuk perhitungan laba bersih.</p>
    </div>
    <button class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#modalAddExpense">
        <i class="bi bi-plus-lg me-1"></i> Catat Pengeluaran Baru
    </button>
</div>

<!-- Filter Bar -->
<div class="card card-coffee p-3 mb-4">
    <form method="GET" action="/expenses" class="row g-2 align-items-end">
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="<?= $e($filters['start_date']) ?>">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="<?= $e($filters['end_date']) ?>">
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Kategori Biaya</label>
            <select name="category" class="form-select form-select-sm">
                <option value="">-- Semua Kategori --</option>
                <option value="Listrik & Air" <?= ($filters['category'] ?? '') === 'Listrik & Air' ? 'selected' : '' ?>>Listrik & Air</option>
                <option value="Es Batu Kristal" <?= ($filters['category'] ?? '') === 'Es Batu Kristal' ? 'selected' : '' ?>>Es Batu Kristal</option>
                <option value="Transport & Logistik" <?= ($filters['category'] ?? '') === 'Transport & Logistik' ? 'selected' : '' ?>>Transport & Logistik</option>
                <option value="Sewa Tempat" <?= ($filters['category'] ?? '') === 'Sewa Tempat' ? 'selected' : '' ?>>Sewa Tempat</option>
                <option value="Peralatan & Perawatan Mesin" <?= ($filters['category'] ?? '') === 'Peralatan & Perawatan Mesin' ? 'selected' : '' ?>>Peralatan & Perawatan Mesin</option>
                <option value="Kebersihan & Perlengkapan" <?= ($filters['category'] ?? '') === 'Kebersihan & Perlengkapan' ? 'selected' : '' ?>>Kebersihan & Perlengkapan</option>
                <option value="Lain-lain" <?= ($filters['category'] ?? '') === 'Lain-lain' ? 'selected' : '' ?>>Lain-lain</option>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-coffee flex-grow-1">Filter</button>
            <a href="/expenses" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- Total Highlight -->
<div class="alert alert-light border shadow-sm d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="text-muted small">Total Pengeluaran pada Periode Terpilih:</span>
        <h4 class="fw-bold text-danger mb-0"><?= $formatRupiah($totalFiltered) ?></h4>
    </div>
    <span class="badge bg-secondary-subtle text-secondary"><?= count($expenses) ?> transaksi pengeluaran</span>
</div>

<!-- Expenses Table -->
<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light small">
                <tr>
                    <th>No. Pengeluaran</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Sumber Dana</th>
                    <th>Nominal</th>
                    <th>Dicatat Oleh</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($expenses)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada pengeluaran yang dicatat pada periode ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($expenses as $exp): ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border font-monospace"><?= $e($exp['expense_number']) ?></span></td>
                            <td class="small text-muted"><?= $formatDate($exp['expense_date'], false) ?></td>
                            <td><span class="badge bg-secondary-subtle text-secondary"><?= $e($exp['category']) ?></span></td>
                            <td>
                                <?php if ($exp['payment_source'] === 'cash_drawer'): ?>
                                    <span class="badge bg-warning-subtle text-warning"><i class="bi bi-wallet2 me-1"></i> Laci Kasir</span>
                                <?php else: ?>
                                    <span class="badge bg-info-subtle text-info"><i class="bi bi-bank me-1"></i> Rekening Bank</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-danger"><?= $formatRupiah($exp['amount']) ?></td>
                            <td class="small text-muted"><?= $e($exp['user_name']) ?></td>
                            <td class="small text-muted"><?= $e($exp['notes'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add Expense -->
<div class="modal fade" id="modalAddExpense" tabindex="-1">
    <div class="modal-dialog">
        <form action="/expenses" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Catat Pengeluaran Operasional</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori Pengeluaran</label>
                    <select name="category" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Listrik & Air">Listrik & Air</option>
                        <option value="Es Batu Kristal">Es Batu Kristal</option>
                        <option value="Transport & Logistik">Transport & Logistik</option>
                        <option value="Sewa Tempat">Sewa Tempat</option>
                        <option value="Peralatan & Perawatan Mesin">Peralatan & Perawatan Mesin</option>
                        <option value="Kebersihan & Perlengkapan">Kebersihan & Perlengkapan</option>
                        <option value="Lain-lain">Lain-lain</option>
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tanggal</label>
                        <input type="date" name="expense_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Nominal (Rp)</label>
                        <input type="number" name="amount" class="form-control form-control-sm" placeholder="Contoh: 50000" min="500" step="500" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Sumber Dana Pembayaran</label>
                    <select name="payment_source" class="form-select form-select-sm" required>
                        <option value="cash_drawer">Diambil dari Laci Kas Kasir (Mengurangi Kas Shift)</option>
                        <option value="bank">Rekening Bank / Non-Laci (Tidak Mempengaruhi Laci Kas)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keterangan / Rincian Biaya</label>
                    <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Contoh: Beli es kristal 2 karung untuk shift pagi" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-coffee btn-sm">Simpan Pengeluaran</button>
            </div>
        </form>
    </div>
</div>
