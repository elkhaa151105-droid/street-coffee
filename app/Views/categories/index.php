<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Kategori Menu</h4>
        <p class="text-muted small mb-0">Kelola kelompok menu untuk mempermudah navigasi pada layar kasir.</p>
    </div>
    <button class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </button>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th class="text-center">Status</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada kategori yang ditambahkan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $idx => $cat): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-bold text-dark"><?= $e($cat['name']) ?></td>
                            <td class="text-muted small"><?= $e($cat['description'] ?: '-') ?></td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border"><?= $cat['product_count'] ?> menu</span>
                            </td>
                            <td class="text-center">
                                <?php if ($cat['is_active']): ?>
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditCategory<?= $cat['id'] ?>" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if ($cat['product_count'] == 0): ?>
                                    <form action="/categories/delete/<?= $cat['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori <?= $e($cat['name']) ?>?')">
                                        <?= $csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($categories as $cat): ?>
<!-- Modal Edit Kategori -->
<div class="modal fade" id="modalEditCategory<?= $cat['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form action="/categories/update/<?= $cat['id'] ?>" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" value="<?= $e($cat['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2"><?= $e($cat['description']) ?></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act<?= $cat['id'] ?>" <?= $cat['is_active'] ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="act<?= $cat['id'] ?>">Status Aktif</label>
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

<!-- Modal Add Category -->
<div class="modal fade" id="modalAddCategory" tabindex="-1">
    <div class="modal-dialog">
        <form action="/categories" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Coffee Milk, Signature Drink" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Keterangan singkat kategori..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addAct" checked>
                    <label class="form-check-label small" for="addAct">Status Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-coffee btn-sm">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
