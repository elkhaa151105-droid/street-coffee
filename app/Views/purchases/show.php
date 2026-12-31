<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="card card-coffee p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <span class="badge bg-secondary-subtle text-secondary font-monospace"><?= $e($purchase['purchase_number']) ?></span>
                    <h5 class="fw-bold text-dark mt-1 mb-0">Dokumen Pembelian Bahan</h5>
                </div>
                <div class="d-flex gap-2">
                    <a href="/purchases" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <?php if ($purchase['status'] === 'draft'): ?>
                        <form action="/purchases/receive/<?= $purchase['id'] ?>" method="POST" onsubmit="return confirm('Konfirmasi penerimaan barang fisik ini? Stok akan otomatis bertambah ke sistem.')">
                            <?= $csrfField() ?>
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-box-seam me-1"></i> Konfirmasi Terima Barang
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Header Info -->
            <div class="row g-3 mb-4 p-3 bg-light rounded-3 border">
                <div class="col-sm-4">
                    <span class="text-muted small d-block">Pemasok (Vendor)</span>
                    <span class="fw-bold text-dark"><?= $e($purchase['supplier_name']) ?></span>
                    <div class="small text-muted"><?= $e($purchase['supplier_phone'] ?: '-') ?></div>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted small d-block">Tanggal Dokumen</span>
                    <span class="fw-semibold text-dark"><?= $formatDate($purchase['purchase_date'], false) ?></span>
                    <div class="small text-muted">Dibuat oleh: <?= $e($purchase['user_name']) ?></div>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted small d-block">Status Penerimaan</span>
                    <?php if ($purchase['status'] === 'received'): ?>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Sudah Diterima</span>
                        <div class="small text-muted mt-1"><?= $formatDate($purchase['received_date']) ?></div>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i> Draft Belum Diterima</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Items Table -->
            <h6 class="fw-bold text-dark mb-3">Rincian Barang yang Dipesan</h6>
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0 table-mobile-cards">
                    <thead class="table-light small">
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>Nama Barang</th>
                            <th>Tipe</th>
                            <th class="text-center">Jumlah (Qty)</th>
                            <th class="text-end">Harga Beli Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($purchase['items'] as $idx => $it): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td class="fw-bold text-dark"><?= $e($it['item_name']) ?></td>
                                <td>
                                    <span class="badge <?= $it['item_type'] === 'ingredient' ? 'bg-info-subtle text-info' : 'bg-warning-subtle text-warning' ?>">
                                        <?= $it['item_type'] === 'ingredient' ? 'Bahan Baku' : 'Kemasan Jadi' ?>
                                    </span>
                                </td>
                                <td class="text-center fw-semibold">
                                    <?= number_format($it['quantity'], 2) ?> <?= $e($it['item_unit']) ?>
                                </td>
                                <td class="text-end"><?= $formatRupiah($it['unit_price']) ?></td>
                                <td class="text-end fw-bold text-dark"><?= $formatRupiah($it['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="5" class="text-end fw-bold">Total Pembelian:</th>
                            <th class="text-end fw-bold fs-6 text-coffee-brown"><?= $formatRupiah($purchase['total_amount']) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <?php if (!empty($purchase['notes'])): ?>
                <div class="p-3 bg-light rounded-3 border">
                    <span class="text-muted small fw-bold d-block mb-1">Catatan Dokumen:</span>
                    <p class="mb-0 small text-dark"><?= nl2br($e($purchase['notes'])) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
