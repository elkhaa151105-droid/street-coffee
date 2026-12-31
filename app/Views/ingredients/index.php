<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Master Bahan Baku & Satuan</h4>
        <p class="text-muted small mb-0">Kelola inventori bahan baku kopi, susu, kemasan, dan sirup dengan satuan standar (gram, ml, pcs).</p>
    </div>
    <button class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#modalAddIngredient">
        <i class="bi bi-plus-lg me-1"></i> Tambah Bahan Baku
    </button>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Bahan</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Harga Pokok Satuan</th>
                    <th>Saldo Stok</th>
                    <th>Batas Minimum</th>
                    <th class="text-center">Status Stok</th>
                    <th class="text-end" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ingredients)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada bahan baku yang terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ingredients as $ing): ?>
                        <?php $isLow = (float)$ing['stock_balance'] <= (float)$ing['min_stock']; ?>
                        <tr class="<?= $isLow ? 'table-warning' : '' ?>">
                            <td><span class="badge bg-light text-dark border font-monospace"><?= $e($ing['code']) ?></span></td>
                            <td class="fw-bold text-dark"><?= $e($ing['name']) ?></td>
                            <td><span class="badge bg-secondary-subtle text-secondary"><?= $e($ing['category']) ?></span></td>
                            <td><span class="badge bg-info-subtle text-info"><?= $e($ing['unit']) ?></span></td>
                            <td class="fw-semibold text-dark"><?= $formatRupiah($ing['unit_cost']) ?> / <?= $e($ing['unit']) ?></td>
                            <td class="fw-bold <?= $isLow ? 'text-danger' : 'text-success' ?>">
                                <?= number_format($ing['stock_balance'], 1) ?> <?= $e($ing['unit']) ?>
                            </td>
                            <td class="text-muted small">
                                <?= number_format($ing['min_stock'], 1) ?> <?= $e($ing['unit']) ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isLow): ?>
                                    <span class="badge bg-danger-subtle text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Menipis</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success">Aman</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditIng<?= $ing['id'] ?>" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($ingredients as $ing): ?>
<!-- Modal Edit Ingredient -->
<div class="modal fade" id="modalEditIng<?= $ing['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form action="/ingredients/update/<?= $ing['id'] ?>" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Bahan Baku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Kode</label>
                        <input type="text" name="code" class="form-control form-control-sm text-uppercase" value="<?= $e($ing['code']) ?>" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label small fw-semibold">Nama Bahan</label>
                        <input type="text" name="name" class="form-control form-control-sm" value="<?= $e($ing['name']) ?>" required>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <input type="text" name="category" class="form-control form-control-sm" value="<?= $e($ing['category']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Satuan Standar</label>
                        <select name="unit" class="form-select form-select-sm" required>
                            <option value="gram" <?= $ing['unit'] === 'gram' ? 'selected' : '' ?>>gram (Bubuk / Biji Kopi)</option>
                            <option value="ml" <?= $ing['unit'] === 'ml' ? 'selected' : '' ?>>ml (Susu / Sirup / Cairan)</option>
                            <option value="pcs" <?= $ing['unit'] === 'pcs' ? 'selected' : '' ?>>pcs (Cup / Tutup / Sedotan)</option>
                        </select>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Harga Pokok (Rp / Satuan)</label>
                        <input type="number" name="unit_cost" class="form-control form-control-sm" value="<?= (float)$ing['unit_cost'] ?>" min="0" step="0.01" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Stok Minimum Peringatan</label>
                        <input type="number" name="min_stock" class="form-control form-control-sm" value="<?= (float)$ing['min_stock'] ?>" min="0" step="0.1" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-coffee btn-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Add Ingredient -->
<div class="modal fade" id="modalAddIngredient" tabindex="-1">
    <div class="modal-dialog">
        <form action="/ingredients" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Bahan Baku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Kode</label>
                        <input type="text" name="code" class="form-control form-control-sm text-uppercase" placeholder="ING-XXX" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label small fw-semibold">Nama Bahan</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Fresh Milk Pasteurisasi" required>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <input type="text" name="category" class="form-control form-control-sm" placeholder="Biji Kopi, Dairy, Sirup, Packaging">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Satuan Standar</label>
                        <select name="unit" class="form-select form-select-sm" required>
                            <option value="gram">gram (Bubuk / Biji Kopi)</option>
                            <option value="ml">ml (Susu / Sirup / Cairan)</option>
                            <option value="pcs">pcs (Cup / Tutup / Sedotan)</option>
                        </select>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">HPP Satuan (Rp / Satuan)</label>
                        <input type="number" name="unit_cost" class="form-control form-control-sm" placeholder="Contoh: 22" min="0" step="0.01" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Batas Minimum Peringatan</label>
                        <input type="number" name="min_stock" class="form-control form-control-sm" placeholder="Contoh: 1000" min="0" step="0.1" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Saldo Stok Awal Saat Ini</label>
                    <input type="number" name="initial_stock" class="form-control form-control-sm" placeholder="0" min="0" step="0.1" value="0">
                    <div class="form-text" style="font-size: 0.75rem;">Stok awal akan dicatat ke riwayat pergerakan stok secara otomatis.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-coffee btn-sm">Simpan Bahan</button>
            </div>
        </form>
    </div>
</div>
