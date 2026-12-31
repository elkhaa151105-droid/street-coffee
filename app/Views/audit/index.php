<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Audit Log & Jejak Aktivitas Sistem</h4>
        <p class="text-muted small mb-0">Catatan kronologis seluruh tindakan penting (login, transaksi, penyesuaian stok, void, dll) untuk integritas operasional.</p>
    </div>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light small">
                <tr>
                    <th>Waktu (WIB)</th>
                    <th>Pengguna</th>
                    <th>Aksi</th>
                    <th>Entitas</th>
                    <th>Rincian Catatan</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada catatan aktivitas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $l): ?>
                        <tr>
                            <td class="small text-muted"><?= $formatDate($l['created_at']) ?></td>
                            <td>
                                <div class="fw-semibold text-dark small"><?= $e($l['user_name'] ?: 'Sistem') ?></div>
                                <span class="badge <?= ($l['user_role'] ?? '') === 'owner' ? 'badge-role-owner' : 'badge-role-kasir' ?>" style="font-size: 0.65rem;">
                                    <?= $e($l['user_role'] ?: 'Guest') ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-secondary font-monospace" style="font-size: 0.72rem;"><?= $e($l['action']) ?></span>
                            </td>
                            <td class="small text-muted font-monospace">
                                <?= $e($l['entity_type']) ?><?= $l['entity_id'] ? '#' . $l['entity_id'] : '' ?>
                            </td>
                            <td class="small text-dark"><?= $e($l['details'] ?: '-') ?></td>
                            <td class="small text-muted font-monospace"><?= $e($l['ip_address']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
