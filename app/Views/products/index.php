<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Daftar Menu & Produk</h4>
        <p class="text-muted small mb-0">Kelola katalog minuman racikan resep dan produk kemasan jadi.</p>
    </div>
    <a href="/products/create" class="btn btn-coffee">
        <i class="bi bi-plus-lg me-1"></i> Tambah Menu / Produk
    </a>
</div>

<div class="card card-coffee p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-mobile-cards">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">Foto</th>
                    <th>SKU & Nama Menu</th>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th>Harga Dasar</th>
                    <th>Stok / Varian</th>
                    <th class="text-center">Tersedia</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada produk yang terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>
                                <?php if (!empty($prod['image'])): ?>
                                    <img src="<?= $e($prod['image']) ?>" alt="Foto" class="rounded-3 object-fit-cover" style="width: 44px; height: 44px;">
                                <?php else: ?>
                                    <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-secondary border" style="width: 44px; height: 44px;">
                                        <i class="bi bi-cup-hot fs-5 text-coffee-brown"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <?= $e($prod['name']) ?>
                                    <?php if ((int)$prod['is_active'] !== 1): ?>
                                        <span class="cd-chip cd-chip-error ms-1">Nonaktif</span>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;"><?= $e($prod['sku']) ?></span>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary"><?= $e($prod['category_name']) ?></span>
                            </td>
                            <td>
                                <?php if ($prod['product_type'] === 'recipe'): ?>
                                    <span class="badge bg-info-subtle text-info border border-info border-opacity-25">Racikan Resep</span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-25">Produk Kemasan</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold text-dark">
                                <?= $formatRupiah($prod['base_price']) ?>
                            </td>
                            <td>
                                <?php if ($prod['product_type'] === 'recipe'): ?>
                                    <span class="small text-muted"><?= $prod['variant_count'] ?> varian aktif</span>
                                <?php else: ?>
                                    <span class="badge <?= $prod['packaged_stock'] <= $prod['packaged_min_stock'] ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?>">
                                        <?= (int)$prod['packaged_stock'] ?> unit
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <form action="/products/toggle-availability/<?= $prod['id'] ?>" method="POST" class="d-inline">
                                    <?= $csrfField() ?>
                                    <button type="submit" class="btn btn-sm <?= $prod['is_available'] ? 'btn-success' : 'btn-outline-danger' ?> py-0 px-2" style="font-size: 0.75rem;">
                                        <?= $prod['is_available'] ? 'Tersedia' : 'Habis' ?>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <?php if ($prod['product_type'] === 'recipe'): ?>
                                    <a href="/recipes" class="btn btn-sm btn-outline-info me-1" title="Atur Resep">
                                        <i class="bi bi-journal-text"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="/products/edit/<?= $prod['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
