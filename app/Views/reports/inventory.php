<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Laporan Persediaan & Valuasi Stok</h4>
        <p class="text-muted small mb-0">Laporan posisi saldo fisik bahan baku, ambang batas minimum, dan nilai aset persediaan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/reports/inventory/export-csv" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Ekspor CSV
        </a>
    </div>
</div>

<div class="card card-coffee p-0 overflow-hidden mb-4">
    <div class="p-3 bg-light border-bottom">
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-boxes me-1 text-coffee-brown"></i> Rincian Persediaan Bahan Baku</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light small">
                <tr>
                    <th>Kode</th>
                    <th>Nama Bahan Baku</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th class="text-end">Saldo Stok</th>
                    <th class="text-end">Batas Min.</th>
                    <th class="text-end">HPP Satuan</th>
                    <th class="text-end">Valuasi Aset</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalVal = 0.0;
                foreach ($ingredients as $ing): 
                    $val = (float)$ing['stock_balance'] * (float)$ing['unit_cost'];
                    $totalVal += $val;
                    $isLow = (float)$ing['stock_balance'] <= (float)$ing['min_stock'];
                ?>
                    <tr class="<?= $isLow ? 'table-warning' : '' ?>">
                        <td><span class="badge bg-light text-dark border font-monospace"><?= $e($ing['code']) ?></span></td>
                        <td class="fw-bold text-dark"><?= $e($ing['name']) ?></td>
                        <td><span class="badge bg-secondary-subtle text-secondary"><?= $e($ing['category']) ?></span></td>
                        <td><span class="badge bg-info-subtle text-info"><?= $e($ing['unit']) ?></span></td>
                        <td class="text-end fw-bold <?= $isLow ? 'text-danger' : 'text-success' ?>">
                            <?= number_format($ing['stock_balance'], 1) ?> <?= $e($ing['unit']) ?>
                        </td>
                        <td class="text-end text-muted small"><?= number_format($ing['min_stock'], 1) ?> <?= $e($ing['unit']) ?></td>
                        <td class="text-end small"><?= $formatRupiah($ing['unit_cost']) ?></td>
                        <td class="text-end fw-bold text-dark"><?= $formatRupiah($val) ?></td>
                        <td class="text-center">
                            <?php if ($isLow): ?>
                                <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Menipis</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success">Aman</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="7" class="text-end fw-bold">Total Valuasi Bahan Baku:</th>
                    <th class="text-end fw-bold fs-6 text-coffee-brown"><?= $formatRupiah($totalVal) ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php if (!empty($packaged)): ?>
<div class="card card-coffee p-0 overflow-hidden mb-4">
    <div class="p-3 bg-light border-bottom">
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-1 text-primary"></i> Rincian Persediaan Produk Kemasan Jadi</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light small">
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Saldo Stok</th>
                    <th class="text-end">Batas Min.</th>
                    <th class="text-end">HPP Beli Satuan</th>
                    <th class="text-end">Valuasi Aset</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totalPackagedVal = 0.0;
                foreach ($packaged as $pp):
                    $pVal = (float)$pp['packaged_stock'] * (float)$pp['packaged_unit_cost'];
                    $totalPackagedVal += $pVal;
                    $isLow = (float)$pp['packaged_stock'] <= (float)$pp['packaged_min_stock'];
                ?>
                    <tr class="<?= $isLow ? 'table-warning' : '' ?>">
                        <td><span class="badge bg-light text-dark border font-monospace"><?= $e($pp['sku']) ?></span></td>
                        <td class="fw-bold text-dark"><?= $e($pp['name']) ?></td>
                        <td><span class="badge bg-secondary-subtle text-secondary"><?= $e($pp['category_name']) ?></span></td>
                        <td class="text-end fw-bold <?= $isLow ? 'text-danger' : 'text-success' ?>">
                            <?= number_format($pp['packaged_stock'], 0) ?> pcs
                        </td>
                        <td class="text-end text-muted small"><?= number_format($pp['packaged_min_stock'], 0) ?> pcs</td>
                        <td class="text-end small"><?= $formatRupiah($pp['packaged_unit_cost']) ?></td>
                        <td class="text-end fw-bold text-dark"><?= $formatRupiah($pVal) ?></td>
                        <td class="text-center">
                            <?php if ($isLow): ?>
                                <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Menipis</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success">Aman</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="6" class="text-end fw-bold">Total Valuasi Produk Kemasan:</th>
                    <th class="text-end fw-bold fs-6 text-coffee-brown"><?= $formatRupiah($totalPackagedVal) ?></th>
                    <th></th>
                </tr>
                <tr>
                    <th colspan="6" class="text-end fw-bold">Grand Total Valuasi Seluruh Persediaan:</th>
                    <th class="text-end fw-bold fs-5 text-success"><?= $formatRupiah($totalVal + $totalPackagedVal) ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php endif; ?>
