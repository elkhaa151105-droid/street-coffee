<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card card-coffee p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Buat Dokumen Pembelian Bahan (PO)</h5>
                    <span class="text-muted small">Pilih pemasok dan masukkan daftar bahan yang dibeli</span>
                </div>
                <a href="/purchases" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="/purchases" method="POST" id="purchaseForm">
                <?= $csrfField() ?>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Pilih Pemasok (Vendor)</label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Pemasok --</option>
                            <?php foreach ($suppliers as $sup): ?>
                                <option value="<?= $sup['id'] ?>"><?= $e($sup['name']) ?> (<?= $e($sup['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Pembelian</label>
                        <input type="date" name="purchase_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <!-- Table Item Pembelian -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-cart-plus me-1 text-coffee-brown"></i> Rincian Barang yang Dibeli</h6>
                    <button type="button" class="btn btn-sm btn-coffee" onclick="addItemRow()">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Item
                    </button>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle table-mobile-cards table-mobile-form-cards">
                        <thead class="table-light small">
                            <tr>
                                <th style="width: 45%;">Nama Bahan / Produk</th>
                                <th style="width: 20%;">Jumlah (Qty)</th>
                                <th style="width: 20%;">Harga Beli Satuan (Rp)</th>
                                <th style="width: 15%;">Subtotal (Rp)</th>
                                <th style="width: 40px;" class="text-center"></th>
                            </tr>
                        </thead>
                        <tbody id="purchaseItemRows">
                            <!-- Items inserted by JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Total Box -->
                <div class="p-3 bg-light rounded-3 mb-4 border d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Total Estimasi Tagihan Pembelian:</span>
                        <h4 class="fw-bold text-dark mb-0" id="totalPurchaseDisplay">Rp 0</h4>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="auto_receive" value="1" id="autoRecSwitch" checked>
                        <label class="form-check-label small fw-semibold text-dark" for="autoRecSwitch">
                            Langsung Konfirmasi Penerimaan (Stok Langsung Bertambah)
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Catatan / Keterangan Pembelian</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Catatan no faktur fisik atau info pengiriman..."></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/purchases" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-coffee px-4">Simpan Dokumen Pembelian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<template id="itemSelectOptions">
    <option value="">-- Pilih Bahan Baku / Produk --</option>
    <optgroup label="Bahan Baku Racikan">
        <?php foreach ($ingredients as $ing): ?>
            <option value="ingredient:<?= $ing['id'] ?>" data-price="<?= (float)$ing['unit_cost'] ?>" data-unit="<?= $e($ing['unit']) ?>">
                <?= $e($ing['name']) ?> (<?= $e($ing['unit']) ?>)
            </option>
        <?php endforeach; ?>
    </optgroup>
    <optgroup label="Produk Kemasan Jadi">
        <?php foreach ($packagedProducts as $pp): ?>
            <option value="packaged:<?= $pp['id'] ?>" data-price="<?= (float)$pp['packaged_unit_cost'] ?>" data-unit="pcs">
                <?= $e($pp['name']) ?> (pcs)
            </option>
        <?php endforeach; ?>
    </optgroup>
</template>

<script>
function addItemRow() {
    const tbody = document.getElementById('purchaseItemRows');
    const tr = document.createElement('tr');
    tr.className = 'po-row';
    const optionsHtml = document.getElementById('itemSelectOptions').innerHTML;

    tr.innerHTML = `
        <td data-label="Nama Bahan / Produk">
            <input type="hidden" name="item_types[]" class="row-type" value="ingredient">
            <input type="hidden" name="item_ids[]" class="row-id" value="">
            <select class="form-select form-select-sm row-select" required onchange="onPoItemSelect(this)">
                ${optionsHtml}
            </select>
        </td>
        <td data-label="Jumlah (Qty)">
            <div class="input-group input-group-sm">
                <input type="number" name="quantities[]" class="form-control row-qty" value="1" min="0.001" step="0.001" required oninput="recalcPo()">
                <span class="input-group-text row-unit-badge bg-light">-</span>
            </div>
        </td>
        <td data-label="Harga Beli Satuan (Rp)">
            <input type="number" name="unit_prices[]" class="form-control form-control-sm row-price" value="0" min="0" step="50" required oninput="recalcPo()">
        </td>
        <td data-label="Subtotal (Rp)">
            <span class="fw-bold text-dark row-subtotal">Rp 0</span>
        </td>
        <td data-label="Aksi" class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePoRow(this)">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    recalcPo();
}

function removePoRow(btn) {
    if (document.querySelectorAll('.po-row').length <= 1) {
        alert('Minimal harus ada 1 item barang dalam dokumen pembelian.');
        return;
    }
    btn.closest('tr').remove();
    recalcPo();
}

function onPoItemSelect(sel) {
    const val = sel.value;
    const row = sel.closest('tr');
    if (!val) return;

    const [type, id] = val.split(':');
    row.querySelector('.row-type').value = type;
    row.querySelector('.row-id').value = id;

    const opt = sel.options[sel.selectedIndex];
    const unit = opt.dataset.unit || '-';
    const price = parseFloat(opt.dataset.price || 0);

    row.querySelector('.row-unit-badge').textContent = unit;
    row.querySelector('.row-price').value = price;
    recalcPo();
}

function recalcPo() {
    let grandTotal = 0;
    const rows = document.querySelectorAll('.po-row');

    rows.forEach(r => {
        const qty = parseFloat(r.querySelector('.row-qty').value || 0);
        const price = parseFloat(r.querySelector('.row-price').value || 0);
        const subtotal = qty * price;
        r.querySelector('.row-subtotal').textContent = 'Rp ' + Math.round(subtotal).toLocaleString('id-ID');
        grandTotal += subtotal;
    });

    document.getElementById('totalPurchaseDisplay').textContent = 'Rp ' + Math.round(grandTotal).toLocaleString('id-ID');
}

document.addEventListener('DOMContentLoaded', () => {
    addItemRow();
});
</script>
