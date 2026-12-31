<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Daftar Pemasok (Suppliers)</h4>
        <p class="text-muted small mb-0">Kelola informasi vendor pemasok biji kopi, susu segar, sirup, dan kemasan.</p>
    </div>
    <button class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#modalAddSupplier">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pemasok
    </button>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Vendor</th>
                    <th>Kontak Person</th>
                    <th>Telepon / WA</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th class="text-end" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($suppliers)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada pemasok yang terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($suppliers as $sup): ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border font-monospace"><?= $e($sup['code']) ?></span></td>
                            <td class="fw-bold text-dark"><?= $e($sup['name']) ?></td>
                            <td><?= $e($sup['contact_person'] ?: '-') ?></td>
                            <td><?= $e($sup['phone'] ?: '-') ?></td>
                            <td class="small text-muted"><?= $e($sup['email'] ?: '-') ?></td>
                            <td class="small text-muted"><?= $e($sup['address'] ?: '-') ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditSup<?= $sup['id'] ?>" title="Edit">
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

<?php foreach ($suppliers as $sup): ?>
<!-- Modal Edit Supplier -->
<div class="modal fade" id="modalEditSup<?= $sup['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form action="/suppliers/update/<?= $sup['id'] ?>" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Pemasok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Kode</label>
                        <input type="text" name="code" class="form-control form-control-sm text-uppercase" value="<?= $e($sup['code']) ?>" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label small fw-semibold">Nama Pemasok</label>
                        <input type="text" name="name" class="form-control form-control-sm" value="<?= $e($sup['name']) ?>" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kontak Person</label>
                        <input type="text" name="contact_person" class="form-control form-control-sm" value="<?= $e($sup['contact_person']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">No. HP / Telepon</label>
                        <input type="text" name="phone" class="form-control form-control-sm" value="<?= $e($sup['phone']) ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control form-control-sm" value="<?= $e($sup['email']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <textarea name="address" class="form-control form-control-sm" rows="2"><?= $e($sup['address']) ?></textarea>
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

<!-- Modal Add Supplier -->
<div class="modal fade" id="modalAddSupplier" tabindex="-1">
    <div class="modal-dialog">
        <form action="/suppliers" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Pemasok Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Kode</label>
                        <input type="text" name="code" class="form-control form-control-sm text-uppercase" placeholder="SUP-XXX" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label small fw-semibold">Nama Pemasok</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: CV Kopi Makmur" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kontak Person</label>
                        <input type="text" name="contact_person" class="form-control form-control-sm" placeholder="Nama PIC">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">No. HP / Telepon</label>
                        <input type="text" name="phone" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control form-control-sm" placeholder="sales@vendor.com">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <textarea name="address" class="form-control form-control-sm" rows="2" placeholder="Alamat lengkap vendor..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-coffee btn-sm">Simpan Pemasok</button>
            </div>
        </form>
    </div>
</div>
