<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card card-coffee p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Edit Produk: <?= $e($product['name']) ?></h5>
                    <span class="text-muted small">Perbarui data produk, harga, dan varian</span>
                </div>
                <a href="/products" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="/products/update/<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">
                <?= $csrfField() ?>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode SKU</label>
                        <input type="text" name="sku" class="form-control text-uppercase" value="<?= $e($product['sku']) ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="<?= $e($product['name']) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori Menu</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                    <?= $e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tipe Produk</label>
                        <input type="text" class="form-control bg-light" value="<?= $product['product_type'] === 'recipe' ? 'Racikan Resep' : 'Kemasan Jadi' ?>" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2"><?= $e($product['description']) ?></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Harga Dasar (Rp)</label>
                        <input type="number" name="base_price" class="form-control" value="<?= (int)$product['base_price'] ?>" min="0" step="500" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Foto Produk</label>
                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <?php if (!empty($product['image'])): ?>
                            <div class="mt-2 small text-muted">
                                Foto saat ini: <a href="<?= $e($product['image']) ?>" target="_blank">Lihat Gambar</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($product['product_type'] === 'packaged'): ?>
                    <div class="p-3 bg-light rounded-3 mb-4 border">
                        <h6 class="fw-bold text-dark mb-2">Stok Produk Kemasan</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small">Stok Unit Saat Ini</label>
                                <input type="number" name="packaged_stock" class="form-control form-control-sm" value="<?= (float)$product['packaged_stock'] ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Stok Minimum Peringatan</label>
                                <input type="number" name="packaged_min_stock" class="form-control form-control-sm" value="<?= (float)$product['packaged_min_stock'] ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">HPP Satuan Beli (Rp)</label>
                                <input type="number" name="packaged_unit_cost" class="form-control form-control-sm" value="<?= (float)$product['packaged_unit_cost'] ?>">
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Varian Produk -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-dark mb-0">Varian Produk</h6>
                            <button type="button" class="btn btn-sm btn-outline-coffee" onclick="addNewVariantRow()">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Varian
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle table-mobile-cards table-mobile-form-cards">
                                <thead>
                                    <tr>
                                        <th>Nama Varian</th>
                                        <th>Harga Jual (Rp)</th>
                                        <th>Estimasi HPP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($product['variants'] as $v): ?>
                                        <tr>
                                            <td>
                                                <input type="hidden" name="exist_variant_ids[]" value="<?= $v['id'] ?>">
                                                <input type="text" name="exist_variant_names[]" class="form-control form-control-sm" value="<?= $e($v['variant_name']) ?>" required>
                                            </td>
                                            <td>
                                                <input type="number" name="exist_variant_prices[]" class="form-control form-control-sm" value="<?= (int)$v['price'] ?>" min="0" step="500" required>
                                            </td>
                                            <td class="text-muted small">
                                                <?= $formatRupiah($v['hpp_estimate']) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div id="new-variant-list"></div>
                    </div>
                <?php endif; ?>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_available" value="1" id="availSwitch" <?= $product['is_available'] ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="availSwitch">Tersedia untuk Dijual</label>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="actSwitch" <?= $product['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="actSwitch">Status Aktif Menu</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/products" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-coffee px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addNewVariantRow() {
    const container = document.getElementById('new-variant-list');
    if (!container) return;
    const div = document.createElement('div');
    div.className = 'row g-2 mb-2 align-items-center new-variant-row';
    div.innerHTML = `
        <div class="col-12 col-sm-6">
            <input type="text" name="new_variant_names[]" class="form-control form-control-sm" placeholder="Nama Varian Baru (contoh: Large 14oz)" required>
        </div>
        <div class="col-9 col-sm-4">
            <input type="number" name="new_variant_prices[]" class="form-control form-control-sm" placeholder="Harga Jual (Rp)" min="0" step="500" required>
        </div>
        <div class="col-3 col-sm-2 text-end">
            <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="this.closest('.new-variant-row').remove()"><i class="bi bi-x"></i></button>
        </div>
    `;
    container.appendChild(div);
}
</script>
