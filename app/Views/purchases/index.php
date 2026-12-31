<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Dokumen Pembelian Bahan Baku</h4>
        <p class="text-muted small mb-0">Catat pemesanan ke pemasok dan konfirmasi penerimaan fisik untuk menambah stok bahan.</p>
    </div>
    <a href="/purchases/create" class="btn btn-coffee">
        <i class="bi bi-plus-lg me-1"></i> Buat PO Pembelian
    </a>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light">
                <tr>
                    <th>No. PO</th>
                    <th>Tanggal</th>
                    <th>Pemasok</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-center">Item</th>
                    <th>Total Biaya</th>
                    <th class="text-center">Status</th>
                    <th class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($purchases)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada dokumen pembelian yang dibuat.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($purchases as $p): ?>
                        <tr>
                            <td>
                                <a href="/purchases/show/<?= $p['id'] ?>" class="fw-bold text-decoration-none text-coffee-brown">
                                    <?= $e($p['purchase_number']) ?>
                                </a>
                            </td>
                            <td class="small text-muted"><?= $formatDate($p['purchase_date'], false) ?></td>
                            <td class="fw-semibold text-dark"><?= $e($p['supplier_name']) ?></td>
                            <td class="small text-muted"><?= $e($p['user_name']) ?></td>
                            <td class="text-center"><span class="badge bg-light text-dark border"><?= $p['item_count'] ?> item</span></td>
                            <td class="fw-bold text-dark"><?= $formatRupiah($p['total_amount']) ?></td>
                            <td class="text-center">
                                <?php if ($p['status'] === 'received'): ?>
                                    <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i> Diterima</span>
                                <?php elseif ($p['status'] === 'draft'): ?>
                                    <span class="badge bg-warning-subtle text-warning"><i class="bi bi-hourglass-split me-1"></i> Draft PO</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger">Batal</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="/purchases/show/<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
