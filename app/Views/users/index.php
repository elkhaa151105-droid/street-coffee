<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Manajemen Pengguna (Akun Kasir & Owner)</h4>
        <p class="text-muted small mb-0">Kelola kredensial login kasir gerai dan hak akses peran.</p>
    </div>
    <button class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#modalAddUser">
        <i class="bi bi-person-plus me-1"></i> Tambah Pengguna Baru
    </button>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light small">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Peran (Role)</th>
                    <th>Dibuat Pada</th>
                    <th class="text-center">Status</th>
                    <th class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $idx => $u): ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td class="fw-bold text-dark"><?= $e($u['name']) ?></td>
                        <td><span class="badge bg-light text-dark border font-monospace"><?= $e($u['username']) ?></span></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'owner' ? 'badge-role-owner' : 'badge-role-kasir' ?> text-capitalize">
                                <?= $e($u['role']) ?>
                            </span>
                        </td>
                        <td class="small text-muted"><?= $formatDate($u['created_at']) ?></td>
                        <td class="text-center">
                            <?php if ($u['is_active']): ?>
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($u['id'] !== $authUser['id']): ?>
                                <form action="/users/toggle/<?= $u['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Ubah status aktif akun <?= $e($u['username']) ?>?')">
                                    <?= $csrfField() ?>
                                    <button type="submit" class="btn btn-sm <?= $u['is_active'] ? 'btn-outline-danger' : 'btn-outline-success' ?> py-1 px-2" style="font-size: 0.75rem;">
                                        <?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="small text-muted fst-italic">Akun Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add User -->
<div class="modal fade" id="modalAddUser" tabindex="-1">
    <div class="modal-dialog">
        <form action="/users" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Rian Pratama" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Username Login</label>
                        <input type="text" name="username" class="form-control form-control-sm" placeholder="rian_kasir" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Peran (Role)</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="kasir">Kasir (Akses POS & Shift Saja)</option>
                            <option value="owner">Owner (Akses Penuh Seluruh Modul)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password (Minimal 6 Karakter)</label>
                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Masukkan password" minlength="6" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-coffee btn-sm">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>
