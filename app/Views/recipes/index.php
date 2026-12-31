<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Resep Menu & Analisis HPP</h4>
        <p class="text-muted small mb-0">Formula bahan baku per varian menu untuk penghitungan Harga Pokok Produksi dan pemotongan stok otomatis.</p>
    </div>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light">
                <tr>
                    <th>Menu Minuman</th>
                    <th>Varian</th>
                    <th class="text-center">Jumlah Bahan</th>
                    <th>Harga Jual</th>
                    <th>Estimasi HPP</th>
                    <th>Laba Kotor / Porsi</th>
                    <th class="text-center">Margin (%)</th>
                    <th class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recipes)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada menu racikan yang terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recipes as $r): ?>
                        <?php 
                        $price = (float)$r['price'];
                        $hpp = (float)$r['calculated_hpp'];
                        $profit = $price - $hpp;
                        $margin = $price > 0 ? ($profit / $price) * 100 : 0;
                        ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= $e($r['product_name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $e($r['variant_name']) ?></span></td>
                            <td class="text-center">
                                <?php if ($r['ingredient_count'] > 0): ?>
                                    <span class="badge bg-info-subtle text-info"><?= $r['ingredient_count'] ?> komponen</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger"><i class="bi bi-exclamation-circle me-1"></i> Belum ada resep</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold text-dark"><?= $formatRupiah($price) ?></td>
                            <td class="fw-bold text-coffee-brown"><?= $formatRupiah($hpp) ?></td>
                            <td class="fw-bold text-success"><?= $formatRupiah($profit) ?></td>
                            <td class="text-center">
                                <span class="badge <?= $margin >= 50 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?> fw-bold">
                                    <?= number_format($margin, 1) ?>%
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="/recipes/edit/<?= $r['variant_id'] ?>" class="btn btn-sm btn-outline-coffee">
                                    <i class="bi bi-gear-fill me-1"></i> Resep
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
