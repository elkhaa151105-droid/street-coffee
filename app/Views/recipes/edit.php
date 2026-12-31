<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="card card-coffee p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Formula Resep: <?= $e($variant['product_name']) ?></h5>
                    <span class="badge bg-secondary-subtle text-secondary me-2"><?= $e($variant['variant_name']) ?></span>
                    <span class="text-muted small">Harga Jual: <?= $formatRupiah($variant['price']) ?></span>
                </div>
                <a href="/recipes" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="/recipes/update/<?= $variant['id'] ?>" method="POST" id="recipeForm">
                <?= $csrfField() ?>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-1 text-coffee-brown"></i> Komponen Bahan Baku</h6>
                    <button type="button" class="btn btn-sm btn-coffee" onclick="addIngredientRow()">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Bahan
                    </button>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle table-mobile-cards table-mobile-form-cards" id="recipeTable">
                        <thead class="table-light small">
                            <tr>
                                <th style="width: 45%;">Pilih Bahan Baku</th>
                                <th style="width: 25%;">Takaran per Porsi</th>
                                <th style="width: 20%;">Estimasi Biaya</th>
                                <th style="width: 10%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="recipeRows">
                            <?php if (empty($recipeItems)): ?>
                                <!-- Empty row placeholder will be added by JS -->
                            <?php else: ?>
                                <?php foreach ($recipeItems as $item): ?>
                                    <tr class="recipe-row">
                                        <td>
                                            <select name="ingredient_ids[]" class="form-select form-select-sm ing-select" required onchange="onIngredientChange(this)">
                                                <option value="">-- Pilih Bahan --</option>
                                                <?php foreach ($allIngredients as $ai): ?>
                                                    <option value="<?= $ai['id'] ?>" 
                                                            data-cost="<?= (float)$ai['unit_cost'] ?>" 
                                                            data-unit="<?= $e($ai['unit']) ?>"
                                                            <?= $ai['id'] == $item['ingredient_id'] ? 'selected' : '' ?>>
                                                        <?= $e($ai['name']) ?> (Rp <?= number_format($ai['unit_cost'], 0) ?>/<?= $e($ai['unit']) ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="quantities[]" class="form-control ing-qty" value="<?= (float)$item['quantity'] ?>" min="0.001" step="0.001" required oninput="calculateTotalHpp()">
                                                <span class="input-group-text ing-unit-label bg-light"><?= $e($item['unit']) ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-dark row-cost"><?= $formatRupiah($item['item_hpp']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeIngredientRow(this)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Total HPP Summary Box -->
                <div class="p-3 bg-light rounded-3 mb-4 border d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small d-block">Total Estimasi HPP per Cup:</span>
                        <h4 class="fw-bold text-coffee-brown mb-0" id="totalHppDisplay">Rp 0</h4>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small d-block">Margin Laba Kotor:</span>
                        <h5 class="fw-bold text-success mb-0" id="marginDisplay">0%</h5>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/recipes" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-coffee px-4">Simpan Resep</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Template Ingredient Option List for JavaScript -->
<template id="ingOptionsTemplate">
    <option value="">-- Pilih Bahan --</option>
    <?php foreach ($allIngredients as $ai): ?>
        <option value="<?= $ai['id'] ?>" data-cost="<?= (float)$ai['unit_cost'] ?>" data-unit="<?= $e($ai['unit']) ?>">
            <?= $e($ai['name']) ?> (Rp <?= number_format($ai['unit_cost'], 0) ?>/<?= $e($ai['unit']) ?>)
        </option>
    <?php endforeach; ?>
</template>

<script>
const sellingPrice = <?= (float)$variant['price'] ?>;

function addIngredientRow() {
    const tbody = document.getElementById('recipeRows');
    const tr = document.createElement('tr');
    tr.className = 'recipe-row';
    const optionsHtml = document.getElementById('ingOptionsTemplate').innerHTML;
    
    tr.innerHTML = `
        <td data-label="Pilih Bahan Baku">
            <select name="ingredient_ids[]" class="form-select form-select-sm ing-select" required onchange="onIngredientChange(this)">
                ${optionsHtml}
            </select>
        </td>
        <td data-label="Takaran per Porsi">
            <div class="input-group input-group-sm">
                <input type="number" name="quantities[]" class="form-control ing-qty" value="1" min="0.001" step="0.001" required oninput="calculateTotalHpp()">
                <span class="input-group-text ing-unit-label bg-light">-</span>
            </div>
        </td>
        <td data-label="Estimasi Biaya">
            <span class="fw-bold text-dark row-cost">Rp 0</span>
        </td>
        <td data-label="Aksi" class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeIngredientRow(this)">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    calculateTotalHpp();
}

function removeIngredientRow(btn) {
    btn.closest('tr').remove();
    calculateTotalHpp();
}

function onIngredientChange(selectElem) {
    const selected = selectElem.options[selectElem.selectedIndex];
    const row = selectElem.closest('tr');
    const unitLabel = row.querySelector('.ing-unit-label');
    if (selected && selected.dataset.unit) {
        unitLabel.textContent = selected.dataset.unit;
    } else {
        unitLabel.textContent = '-';
    }
    calculateTotalHpp();
}

function calculateTotalHpp() {
    let totalHpp = 0;
    const rows = document.querySelectorAll('.recipe-row');

    rows.forEach(row => {
        const select = row.querySelector('.ing-select');
        const qtyInput = row.querySelector('.ing-qty');
        const costSpan = row.querySelector('.row-cost');

        const opt = select.options[select.selectedIndex];
        const costPerUnit = opt ? parseFloat(opt.dataset.cost || 0) : 0;
        const qty = parseFloat(qtyInput.value || 0);

        const rowTotal = costPerUnit * qty;
        costSpan.textContent = 'Rp ' + Math.round(rowTotal).toLocaleString('id-ID');
        totalHpp += rowTotal;
    });

    document.getElementById('totalHppDisplay').textContent = 'Rp ' + Math.round(totalHpp).toLocaleString('id-ID');

    if (sellingPrice > 0) {
        const profit = sellingPrice - totalHpp;
        const marginPct = (profit / sellingPrice) * 100;
        document.getElementById('marginDisplay').textContent = marginPct.toFixed(1) + '% (Untung: Rp ' + Math.round(profit).toLocaleString('id-ID') + ')';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelectorAll('.recipe-row').length === 0) {
        addIngredientRow();
    } else {
        calculateTotalHpp();
    }
});
</script>
