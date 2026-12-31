<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h1 class="h4 fw-semibold text-dark mb-1">Manajemen Persediaan &amp; Stok Opname</h1>
        <p class="text-muted small mb-0">Pantau saldo stok fisik bahan baku, valuasi aset persediaan, dan lakukan penyesuaian stok opname.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#modalAdjustStock">
            <i class="bi bi-sliders" aria-hidden="true"></i> Penyesuaian / Stok Opname
        </button>
    </div>
</div>

<!-- Valuation Summary Card -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card card-coffee p-3 p-md-4 h-100">
            <span class="text-muted small fw-medium d-block">Total Valuasi Nilai Stok</span>
            <h2 class="h3 fw-semibold text-success my-2 tabular-nums"><?= $formatRupiah($totalValuation) ?></h2>
            <span class="small text-muted">Berdasarkan HPP satuan masing-masing bahan</span>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card card-coffee p-3 p-md-4 h-100">
            <span class="text-muted small fw-medium d-block">Jumlah Varian Bahan Baku</span>
            <h2 class="h3 fw-semibold text-dark my-2 tabular-nums"><?= count($ingredients) ?> Item</h2>
            <span class="small text-muted">Komponen racikan resep kopi &amp; minuman</span>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card card-coffee p-3 p-md-4 h-100">
            <span class="text-muted small fw-medium d-block">Produk Kemasan Jadi</span>
            <h2 class="h3 fw-semibold text-dark my-2 tabular-nums"><?= count($packagedProducts) ?> Item</h2>
            <span class="small text-muted">Stok produk ritel siap minum</span>
        </div>
    </div>
</div>

<?php $isMovementFilter = !empty($filterType) || !empty($filterStart) || !empty($filterEnd); ?>
<!-- Tabs Navigation -->
<ul class="nav nav-pills cd-segmented mb-3" id="inventoryTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= !$isMovementFilter ? 'active' : '' ?>" id="tab-balance" data-bs-toggle="pill" data-bs-target="#content-balance" type="button" role="tab" aria-selected="<?= !$isMovementFilter ? 'true' : 'false' ?>">
            <i class="bi bi-boxes me-1" aria-hidden="true"></i> Saldo Stok Terkini
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $isMovementFilter ? 'active' : '' ?>" id="tab-movements" data-bs-toggle="pill" data-bs-target="#content-movements" type="button" role="tab" aria-selected="<?= $isMovementFilter ? 'true' : 'false' ?>">
            <i class="bi bi-clock-history me-1" aria-hidden="true"></i> Riwayat Mutasi Stok
        </button>
    </li>
</ul>

<div class="tab-content" id="inventoryTabsContent">
    <!-- Tab 1: Current Balance -->
    <div class="tab-pane fade <?= !$isMovementFilter ? 'show active' : '' ?>" id="content-balance" role="tabpanel" aria-labelledby="tab-balance">
        <div class="card card-coffee p-0 overflow-hidden mb-4">
            <div class="p-3 bg-light border-bottom">
                <h2 class="h6 fw-semibold text-dark mb-0"><i class="bi bi-cup-hot me-1 text-primary" aria-hidden="true"></i> Bahan Baku Racikan</h2>
            </div>
            <?php if (empty($ingredients)): ?>
                <div class="text-center py-5 px-3 text-muted">
                    <p class="mb-3">Belum ada data bahan baku terdaftar.</p>
                    <a href="/ingredients" class="btn btn-outline-coffee btn-sm">Tambah Bahan Baku</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-mobile-cards">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Bahan</th>
                                <th>Kategori</th>
                                <th>Saldo Stok</th>
                                <th>Batas Min.</th>
                                <th>HPP Satuan</th>
                                <th>Nilai Valuasi</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ingredients as $ing): ?>
                                <?php
                                $val = (float)$ing['stock_balance'] * (float)$ing['unit_cost'];
                                $isLow = (float)$ing['stock_balance'] <= (float)$ing['min_stock'];
                                ?>
                                <tr>
                                    <td><span class="cd-chip cd-chip-tray font-monospace"><?= $e($ing['code']) ?></span></td>
                                    <td class="fw-semibold text-dark"><?= $e($ing['name']) ?></td>
                                    <td><span class="cd-chip cd-chip-tray"><?= $e($ing['category']) ?></span></td>
                                    <td class="fw-semibold tabular-nums <?= $isLow ? 'text-danger' : 'text-success' ?>">
                                        <?= number_format($ing['stock_balance'], 1) ?> <?= $e($ing['unit']) ?>
                                    </td>
                                    <td class="text-muted small tabular-nums"><?= number_format($ing['min_stock'], 1) ?> <?= $e($ing['unit']) ?></td>
                                    <td class="text-muted small tabular-nums"><?= $formatRupiah($ing['unit_cost']) ?> / <?= $e($ing['unit']) ?></td>
                                    <td class="fw-semibold text-dark tabular-nums"><?= $formatRupiah($val) ?></td>
                                    <td class="text-center">
                                        <?php if ($isLow): ?>
                                            <span class="cd-chip cd-chip-error"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i> Menipis</span>
                                        <?php else: ?>
                                            <span class="cd-chip cd-chip-success">Aman</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($packagedProducts)): ?>
            <div class="card card-coffee p-0 overflow-hidden">
                <div class="p-3 bg-light border-bottom">
                    <h2 class="h6 fw-semibold text-dark mb-0"><i class="bi bi-box-seam me-1 text-primary" aria-hidden="true"></i> Produk Kemasan Ritel</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-mobile-cards">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th>Saldo Stok</th>
                                <th>Batas Min.</th>
                                <th>Harga Beli HPP</th>
                                <th>Nilai Valuasi</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($packagedProducts as $pp): ?>
                                <?php
                                $val = (float)$pp['packaged_stock'] * (float)$pp['packaged_unit_cost'];
                                $isLow = (float)$pp['packaged_stock'] <= (float)$pp['packaged_min_stock'];
                                ?>
                                <tr>
                                    <td><span class="cd-chip cd-chip-tray font-monospace"><?= $e($pp['sku']) ?></span></td>
                                    <td class="fw-semibold text-dark"><?= $e($pp['name']) ?></td>
                                    <td class="fw-semibold tabular-nums <?= $isLow ? 'text-danger' : 'text-success' ?>">
                                        <?= (int)$pp['packaged_stock'] ?> unit
                                    </td>
                                    <td class="text-muted small tabular-nums"><?= (int)$pp['packaged_min_stock'] ?> unit</td>
                                    <td class="text-muted small tabular-nums"><?= $formatRupiah($pp['packaged_unit_cost']) ?></td>
                                    <td class="fw-semibold text-dark tabular-nums"><?= $formatRupiah($val) ?></td>
                                    <td class="text-center">
                                        <?php if ($isLow): ?>
                                            <span class="cd-chip cd-chip-error"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i> Menipis</span>
                                        <?php else: ?>
                                            <span class="cd-chip cd-chip-success">Aman</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Tab 2: Stock Movements History -->
    <div class="tab-pane fade <?= $isMovementFilter ? 'show active' : '' ?>" id="content-movements" role="tabpanel" aria-labelledby="tab-movements">
        <div class="card card-coffee p-3 mb-3">
            <form method="GET" action="/inventory" class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="filterMovementType" class="form-label small fw-medium text-muted mb-1">Jenis Mutasi</label>
                    <select id="filterMovementType" name="type" class="form-select form-select-sm">
                        <option value="">Semua Jenis Mutasi</option>
                        <option value="sale" <?= $filterType === 'sale' ? 'selected' : '' ?>>Penjualan Menu (Resep)</option>
                        <option value="purchase" <?= $filterType === 'purchase' ? 'selected' : '' ?>>Pembelian Masuk</option>
                        <option value="adjustment" <?= $filterType === 'adjustment' ? 'selected' : '' ?>>Penyesuaian Fisik (Opname)</option>
                        <option value="waste" <?= $filterType === 'waste' ? 'selected' : '' ?>>Barang Rusak / Basi (Waste)</option>
                        <option value="void_return" <?= $filterType === 'void_return' ? 'selected' : '' ?>>Pembalikan Void Transaksi</option>
                        <option value="initial" <?= $filterType === 'initial' ? 'selected' : '' ?>>Saldo Awal</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="filterStartDate" class="form-label small fw-medium text-muted mb-1">Dari Tanggal</label>
                    <input type="date" id="filterStartDate" name="start_date" class="form-control form-control-sm" value="<?= $e($filterStart ?? '') ?>">
                </div>
                <div class="col-6 col-md-3">
                    <label for="filterEndDate" class="form-label small fw-medium text-muted mb-1">Sampai Tanggal</label>
                    <input type="date" id="filterEndDate" name="end_date" class="form-control form-control-sm" value="<?= $e($filterEnd ?? '') ?>">
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-coffee flex-grow-1">Filter</button>
                    <a href="/inventory" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card card-coffee p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-mobile-cards">
                    <thead>
                        <tr>
                            <th>Waktu Mutasi</th>
                            <th>Barang</th>
                            <th>Jenis Mutasi</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Stok Awal</th>
                            <th class="text-end">Stok Akhir</th>
                            <th>Oleh</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($movements)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <p class="mb-2">Belum ada riwayat mutasi stok untuk filter ini.</p>
                                    <a href="/inventory" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($movements as $m): ?>
                                <tr>
                                    <td class="small text-muted tabular-nums"><?= $formatDate($m['created_at']) ?></td>
                                    <td class="fw-semibold text-dark"><?= $e($m['item_name']) ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = match($m['movement_type']) {
                                            'purchase' => 'cd-chip-success',
                                            'sale', 'void_return' => 'cd-chip-tint',
                                            'adjustment' => 'cd-chip-warning',
                                            'waste' => 'cd-chip-error',
                                            default => 'cd-chip-tray'
                                        };
                                        ?>
                                        <span class="cd-chip <?= $badgeClass ?> text-uppercase" style="font-size: 0.72rem;">
                                            <?= $e($m['movement_type']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end fw-semibold tabular-nums <?= $m['quantity'] > 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $m['quantity'] > 0 ? '+' : '' ?><?= number_format($m['quantity'], 2) ?> <?= $e($m['item_unit']) ?>
                                    </td>
                                    <td class="text-end text-muted small tabular-nums"><?= number_format($m['before_stock'], 2) ?></td>
                                    <td class="text-end fw-semibold text-dark tabular-nums"><?= number_format($m['after_stock'], 2) ?></td>
                                    <td class="small text-muted"><?= $e($m['user_name']) ?></td>
                                    <td class="small text-muted"><?= $e($m['notes'] ?: '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Stock Adjustment / Opname -->
<div class="modal fade" id="modalAdjustStock" tabindex="-1" aria-labelledby="modalAdjustStockTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="/inventory/adjust" method="POST" class="modal-content">
            <?= $csrfField() ?>
            <div class="modal-header">
                <h2 class="modal-title h5 fw-semibold" id="modalAdjustStockTitle">Penyesuaian Stok / Opname</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="adjustItemSelect" class="form-label small fw-medium">Pilih Bahan Baku / Produk</label>
                    <select name="item" class="form-select" required id="adjustItemSelect" onchange="onAdjustSelect(this)">
                        <option value="">Pilih Item</option>
                        <optgroup label="Bahan Baku">
                            <?php foreach ($ingredients as $ing): ?>
                                <option value="ingredient:<?= $ing['id'] ?>" data-current="<?= (float)$ing['stock_balance'] ?>" data-unit="<?= $e($ing['unit']) ?>">
                                    <?= $e($ing['name']) ?> (Sistem: <?= number_format($ing['stock_balance'], 1) ?> <?= $e($ing['unit']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Produk Kemasan">
                            <?php foreach ($packagedProducts as $pp): ?>
                                <option value="packaged:<?= $pp['id'] ?>" data-current="<?= (float)$pp['packaged_stock'] ?>" data-unit="pcs">
                                    <?= $e($pp['name']) ?> (Sistem: <?= (int)$pp['packaged_stock'] ?> pcs)
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="adjustReasonSelect" class="form-label small fw-medium">Alasan Penyesuaian</label>
                    <select id="adjustReasonSelect" name="movement_type" class="form-select" required>
                        <option value="adjustment">Stok Opname / Rekonsiliasi Fisik Rutin</option>
                        <option value="waste">Barang Rusak / Basi / Terbuang (Waste)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="adjustActualStock" class="form-label small fw-medium">Jumlah Stok Fisik Aktual yang Dihitung</label>
                    <div class="input-group">
                        <input type="number" id="adjustActualStock" name="actual_stock" class="form-control" placeholder="0" min="0" step="0.001" required>
                        <span class="input-group-text" id="adjustUnitBadge">-</span>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="adjustNotes" class="form-label small fw-medium">Keterangan / Alasan Wajib</label>
                    <textarea id="adjustNotes" name="notes" class="form-control" rows="2" placeholder="Contoh: Selisih tumpah saat penyiapan / hasil hitung fisik shift malam" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-coffee btn-sm">Simpan Penyesuaian</button>
            </div>
        </form>
    </div>
</div>

<script>
function onAdjustSelect(sel) {
    const opt = sel.options[sel.selectedIndex];
    const unitBadge = document.getElementById('adjustUnitBadge');
    if (opt && opt.dataset.unit) {
        unitBadge.textContent = opt.dataset.unit;
    } else {
        unitBadge.textContent = '-';
    }
}
</script>
