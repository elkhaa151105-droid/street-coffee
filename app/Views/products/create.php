<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card card-coffee p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Tambah Menu / Produk Baru</h5>
                    <span class="text-muted small">Lengkapi informasi produk dan tentukan varian ukuran/suhu</span>
                </div>
                <a href="/products" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="/products" method="POST" enctype="multipart/form-data">
                <?= $csrfField() ?>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode SKU</label>
                        <input type="text" name="sku" class="form-control text-uppercase" placeholder="PRD-XXX" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama Produk</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Es Kopi Susu Aren" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori Menu</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= $e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tipe Produk</label>
                        <select name="product_type" id="product_type" class="form-select" required onchange="toggleProductType(this.value)">
                            <option value="recipe">Racikan Resep (Mengurangi Bahan Baku)</option>
                            <option value="packaged">Produk Kemasan / Jadi (Stok Per Unit)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Komposisi atau catatan rasa..."></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Harga Dasar (Rp)</label>
                        <input type="number" name="base_price" class="form-control" placeholder="0" min="0" step="500" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Foto Produk (Opsional, Max 2MB)</label>
                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>

                <!-- Bagian Khusus Produk Kemasan -->
                <div id="packaged-fields" class="p-3 bg-light rounded-3 mb-4 d-none border">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-box-seam me-1 text-primary"></i> Pengaturan Stok Produk Kemasan</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small">Stok Awal (Unit)</label>
                            <input type="number" name="packaged_stock" class="form-control form-control-sm" value="0" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Stok Minimum Peringatan</label>
                            <input type="number" name="packaged_min_stock" class="form-control form-control-sm" value="5" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">HPP Satuan Beli (Rp)</label>
                            <input type="number" name="packaged_unit_cost" class="form-control form-control-sm" value="0" min="0" step="100">
                        </div>
                    </div>
                </div>

                <!-- Bagian Varian Produk Racikan -->
                <div id="variant-section" class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-layers me-1 text-coffee-brown"></i> Varian Ukuran / Suhu</h6>
                        <button type="button" class="btn btn-sm btn-outline-coffee" onclick="addVariantRow()">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Varian
                        </button>
                    </div>
                    <div class="small text-muted mb-2">Setiap varian memiliki harga dan resep tersendiri (misal Hot, Iced, Regular, Large).</div>
                    
                    <div id="variant-list">
                        <div class="row g-2 mb-2 align-items-center variant-row">
                            <div class="col-12 col-sm-6">
                                <input type="text" name="variant_names[]" class="form-control form-control-sm" placeholder="Nama Varian (contoh: Regular 12oz)" value="Regular" required>
                            </div>
                            <div class="col-9 col-sm-4">
                                <input type="number" name="variant_prices[]" class="form-control form-control-sm" placeholder="Harga Jual (Rp)" min="0" step="500">
                            </div>
                            <div class="col-3 col-sm-2 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeVariantRow(this)" disabled><i class="bi bi-x"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_available" value="1" id="availSwitch" checked>
                    <label class="form-check-label small" for="availSwitch">Tersedia untuk dijual di Kasir</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/products" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-coffee px-4">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleProductType(val) {
    const pkg = document.getElementById('packaged-fields');
    const varSec = document.getElementById('variant-section');
    const isPackaged = val === 'packaged';

    pkg.classList.toggle('d-none', !isPackaged);
    varSec.classList.toggle('d-none', isPackaged);

    pkg.querySelectorAll('input, select').forEach(el => {
        el.disabled = !isPackaged;
    });
    varSec.querySelectorAll('input, select').forEach(el => {
        el.disabled = isPackaged;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const typeSelect = document.getElementById('product_type');
    if (typeSelect) {
        toggleProductType(typeSelect.value);
    }
});

function addVariantRow() {
    const container = document.getElementById('variant-list');
    const div = document.createElement('div');
    div.className = 'row g-2 mb-2 align-items-center variant-row';
    div.innerHTML = `
        <div class="col-12 col-sm-6">
            <input type="text" name="variant_names[]" class="form-control form-control-sm" placeholder="Nama Varian (contoh: Large 14oz)" required>
        </div>
        <div class="col-9 col-sm-4">
            <input type="number" name="variant_prices[]" class="form-control form-control-sm" placeholder="Harga Jual (Rp)" min="0" step="500">
        </div>
        <div class="col-3 col-sm-2 text-end">
            <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeVariantRow(this)"><i class="bi bi-x"></i></button>
        </div>
    `;
    container.appendChild(div);
}

function removeVariantRow(btn) {
    const rows = document.querySelectorAll('.variant-row');
    if (rows.length > 1) {
        btn.closest('.variant-row').remove();
    }
}
</script>
