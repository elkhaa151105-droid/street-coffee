<div class="row g-0 pos-container">
    <!-- LEFT: Menu & Catalog Section -->
    <div class="col-12 col-lg-7 col-xl-8 pos-menu-section">
        <div id="posErrorBanner" class="alert alert-danger d-none align-items-center justify-content-between gap-2 mb-3 rounded-4 border-0" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                <span id="posErrorText"></span>
            </div>
            <button type="button" class="btn-close" onclick="hidePosError()" aria-label="Tutup pesan kesalahan"></button>
        </div>

        <!-- Search and Info Bar -->
        <div class="row g-2 align-items-center mb-3">
            <div class="col-12 col-md-7">
                <label for="posSearchInput" class="visually-hidden">Cari nama kopi, minuman, atau SKU</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-primary"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="text" id="posSearchInput" class="form-control border-start-0 border-end-0 ps-0" placeholder="Cari nama kopi, minuman, atau SKU..." oninput="filterProducts()">
                    <button class="btn btn-outline-secondary border-start-0 d-none" style="border-top-left-radius: 0; border-bottom-left-radius: 0;" type="button" id="clearSearchBtn" onclick="clearPosSearch()" aria-label="Hapus pencarian">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-5 d-flex align-items-center justify-content-between justify-content-md-end gap-2">
                <span class="cd-chip cd-chip-tray px-3 py-2">
                    <i class="bi bi-person-badge text-primary" aria-hidden="true"></i>
                    <span><?= $e($authUser['name']) ?></span>
                    <span aria-hidden="true">&middot;</span>
                    <span class="tabular-nums">Shift #<?= (int)$shift['id'] ?></span>
                </span>
            </div>
        </div>

        <!-- Category Pills Filter -->
        <div class="pos-category-pills" id="categoryPills" role="group" aria-label="Filter kategori menu">
            <button type="button" class="btn btn-sm btn-coffee cat-btn active" data-cat="all" aria-pressed="true" onclick="selectCategory('all', this)">
                <i class="bi bi-grid-fill" aria-hidden="true"></i> Semua Menu
            </button>
            <?php foreach ($categories as $cat): ?>
                <button type="button" class="btn btn-sm btn-outline-coffee cat-btn" data-cat="<?= $cat['id'] ?>" aria-pressed="false" onclick="selectCategory('<?= $cat['id'] ?>', this)">
                    <?= $e($cat['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Product Grid -->
        <?php if (empty($products)): ?>
            <div class="card card-coffee p-5 text-center text-muted">
                <i class="bi bi-cup-hot fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <p class="mb-3">Belum ada menu tersedia untuk dijual.</p>
                <?php if ($authUser && $authUser['role'] === 'owner'): ?>
                    <div><a href="/products/create" class="btn btn-outline-coffee btn-sm">Tambah Produk Baru</a></div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row g-2 g-sm-3" id="productGrid">
                <?php foreach ($products as $p): ?>
                    <?php
                    $hasMultipleVariants = count($p['variants']) > 1;
                    $firstVariant = $p['variants'][0] ?? null;
                    $displayPrice = $firstVariant ? (float)$firstVariant['price'] : (float)$p['base_price'];
                    $isPackaged = $p['product_type'] === 'packaged';
                    $isOutOfStock = $isPackaged && (float)$p['packaged_stock'] <= 0;
                    $productJson = htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8');
                    ?>
                    <div class="col-6 col-sm-4 col-md-4 col-xl-3 product-item"
                         data-cat="<?= $p['category_id'] ?>"
                         data-name="<?= strtolower($e($p['name'])) ?>"
                         data-sku="<?= strtolower($e($p['sku'])) ?>">
                        <div class="card h-100 pos-product-card <?= $isOutOfStock ? 'opacity-50' : '' ?>"
                             role="button"
                             tabindex="0"
                             aria-disabled="<?= $isOutOfStock ? 'true' : 'false' ?>"
                             aria-label="Tambah <?= $e($p['name']) ?>, <?= $formatRupiah($displayPrice) ?><?= $isOutOfStock ? ', stok habis' : '' ?>"
                             onclick="onProductCardClick(<?= $productJson ?>)"
                             onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();onProductCardClick(<?= $productJson ?>);}">
                            <div class="pos-product-img position-relative">
                                <?php if (!empty($p['image'])): ?>
                                    <img src="<?= $e($p['image']) ?>" alt="<?= $e($p['name']) ?>" width="320" height="240" class="w-100 h-100 object-fit-cover">
                                <?php else: ?>
                                    <i class="bi <?= $isPackaged ? 'bi-box-seam' : 'bi-cup-hot-fill' ?>" aria-hidden="true"></i>
                                <?php endif; ?>

                                <?php if ($hasMultipleVariants): ?>
                                    <span class="position-absolute bottom-0 end-0 m-2 cd-chip bg-white text-dark border" style="font-size: 0.72rem; min-height: 24px;">
                                        <?= count($p['variants']) ?> Varian
                                    </span>
                                <?php endif; ?>

                                <?php if ($isPackaged): ?>
                                    <span class="position-absolute top-0 start-0 m-2 cd-chip <?= $isOutOfStock ? 'cd-chip-error' : 'cd-chip-tint' ?>" style="font-size: 0.72rem; min-height: 24px;">
                                        <?= $isOutOfStock ? 'Habis' : 'Stok: ' . (int)$p['packaged_stock'] ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="p-2 p-sm-3 d-flex flex-column justify-content-between flex-grow-1 min-w-0">
                                <div>
                                    <h2 class="h6 fw-semibold text-dark mb-1 text-truncate" style="font-size: 0.94rem;" title="<?= $e($p['name']) ?>"><?= $e($p['name']) ?></h2>
                                    <span class="text-muted d-block mb-1 text-truncate" style="font-size: 0.78rem;"><?= $e($p['category_name']) ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="fw-semibold text-primary tabular-nums" style="font-size: 0.94rem;"><?= $formatRupiah($displayPrice) ?></span>
                                    <span class="cd-chip cd-chip-tray p-0 d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; min-height: 28px;" aria-hidden="true">
                                        <i class="bi bi-plus-lg text-primary" style="font-size: 0.85rem;"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div id="emptySearchMsg" class="card card-coffee p-5 text-center text-muted d-none mt-2">
            <i class="bi bi-search fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
            <p class="mb-3">Menu tidak ditemukan untuk pencarian atau kategori ini.</p>
            <div>
                <button type="button" class="btn btn-outline-coffee btn-sm" onclick="resetPosFilters()">Reset Pencarian &amp; Kategori</button>
            </div>
        </div>
    </div>

    <!-- RIGHT / MOBILE SHEET: Cart & Billing Section -->
    <div class="col-12 col-lg-5 col-xl-4 pos-cart-section" id="posCartSection">
        <!-- Cart Header -->
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-coffee-cream">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary btn-icon-target d-lg-none" onclick="closeMobileCart()" aria-label="Tutup keranjang pesanan">
                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
                <div>
                    <h2 class="h6 fw-semibold text-dark mb-0"><i class="bi bi-cart3 me-1 text-primary" aria-hidden="true"></i> Pesanan Kasir</h2>
                    <span class="small text-muted tabular-nums" id="cartItemCount">0 item</span>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCart()" aria-label="Kosongkan keranjang pesanan">
                <i class="bi bi-trash" aria-hidden="true"></i> Reset
            </button>
        </div>

        <!-- Customer Name Input -->
        <div class="px-3 pt-3 pb-1">
            <label for="customerNameInput" class="form-label small fw-medium text-muted mb-1">Nama Pelanggan</label>
            <input type="text" id="customerNameInput" class="form-control form-control-sm" placeholder="Pelanggan Umum" value="Pelanggan Umum">
        </div>

        <!-- Cart Items List -->
        <div class="pos-cart-items" id="cartItemsList" aria-live="polite">
            <div class="text-center py-5 text-muted" id="emptyCartMsg">
                <i class="bi bi-bag-x fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <p class="mb-0 small">Keranjang masih kosong. Pilih menu di sebelah kiri untuk menambahkan pesanan.</p>
            </div>
        </div>

        <!-- Cart Footer & Calculations -->
        <div class="pos-cart-footer">
            <div class="d-flex justify-content-between small text-muted mb-2">
                <span>Subtotal:</span>
                <span class="fw-semibold text-dark tabular-nums" id="displaySubtotal">Rp 0</span>
            </div>

            <!-- Discount Input -->
            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <label for="discountInput" class="small text-muted mb-0">Potongan Diskon (Rp):</label>
                <input type="number" id="discountInput" class="form-control form-control-sm text-end fw-semibold tabular-nums" style="width: 136px;" min="0" step="500" value="0" oninput="renderCartSummary()">
            </div>

            <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom mb-3">
                <span class="fw-semibold fs-6 text-dark">Total Bayar:</span>
                <span class="fw-semibold fs-4 text-primary tabular-nums" id="displayTotal">Rp 0</span>
            </div>

            <button type="button" class="btn btn-coffee w-100 fw-semibold" id="btnPay" onclick="openPaymentModal()" disabled>
                <i class="bi bi-credit-card-2-front" aria-hidden="true"></i> Lanjut Pembayaran
            </button>
        </div>
    </div>
</div>

<!-- Floating Mobile Cart Bar (visible < 992px when cart has items) -->
<div class="pos-mobile-cart-bar d-none" id="mobileCartBar" role="button" tabindex="0" aria-label="Buka keranjang pesanan" onclick="openMobileCart()" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openMobileCart();}">
    <div class="d-flex align-items-center gap-2">
        <div class="bg-white text-dark rounded-pill px-2 py-1 fw-semibold small tabular-nums" id="mobileCartCountBadge">0 item</div>
        <div>
            <div class="small opacity-75" style="font-size: 0.72rem; line-height: 1.1;">Total Pesanan</div>
            <div class="fw-semibold fs-6 tabular-nums" id="mobileCartTotalDisplay">Rp 0</div>
        </div>
    </div>
    <span class="btn btn-light btn-sm fw-semibold text-primary rounded-pill px-3" aria-hidden="true">
        Keranjang <i class="bi bi-chevron-up ms-1"></i>
    </span>
</div>

<!-- Modal Pilihan Varian Produk -->
<div class="modal fade" id="modalSelectVariant" tabindex="-1" aria-labelledby="modalVariantProdName" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-coffee-cream">
                <div>
                    <h2 class="modal-title h5 fw-semibold" id="modalVariantProdName">Pilih Varian</h2>
                    <span class="text-muted small" id="modalVariantProdCat">Kategori</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog varian"></button>
            </div>
            <div class="modal-body p-4">
                <span class="form-label small fw-medium text-muted d-block mb-2">Pilih Ukuran / Temperatur:</span>
                <div class="d-grid gap-2" id="modalVariantList"></div>

                <div class="mt-3">
                    <label for="modalVariantNotes" class="form-label small fw-medium text-muted">Catatan Khusus (Opsional):</label>
                    <input type="text" id="modalVariantNotes" class="form-control" placeholder="Contoh: Less sugar, extra ice, tanpa sedotan">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pembayaran (Cash & QRIS) -->
<div class="modal fade" id="modalPayment" tabindex="-1" aria-labelledby="modalPaymentTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-coffee-cream">
                <div>
                    <h2 class="modal-title h5 fw-semibold text-dark" id="modalPaymentTitle">Penyelesaian Transaksi</h2>
                    <span class="text-muted small">Total tagihan: <strong class="text-primary fs-6 tabular-nums" id="payModalTotal">Rp 0</strong></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog pembayaran"></button>
            </div>

            <div class="modal-body p-3 p-sm-4">
                <div id="paymentModalError" class="alert alert-danger d-none align-items-center gap-2 small mb-3 rounded-3 border-0" role="alert">
                    <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                    <span id="paymentModalErrorText"></span>
                </div>

                <!-- Tabs Metode Pembayaran -->
                <ul class="nav nav-pills cd-segmented w-100 mb-3" id="paymentTabs" role="tablist">
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link active w-100" id="tab-cash" data-bs-toggle="pill" data-bs-target="#content-cash" type="button" role="tab" onclick="setPaymentMethod('cash')">
                            <i class="bi bi-cash-stack me-1" aria-hidden="true"></i> Tunai (Cash)
                        </button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100" id="tab-qris" data-bs-toggle="pill" data-bs-target="#content-qris" type="button" role="tab" onclick="setPaymentMethod('qris')">
                            <i class="bi bi-qr-code me-1" aria-hidden="true"></i> QRIS Manual
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Cash Tab -->
                    <div class="tab-pane fade show active" id="content-cash" role="tabpanel" aria-labelledby="tab-cash">
                        <label for="cashGivenInput" class="form-label small fw-medium text-muted">Uang Tunai Diterima (Rp):</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text fw-semibold">Rp</span>
                            <input type="number" id="cashGivenInput" class="form-control fw-semibold text-end fs-4 tabular-nums" placeholder="0" min="0" step="1000" oninput="calculateChange()">
                        </div>

                        <!-- Quick Denomination Pills -->
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button type="button" class="btn btn-sm btn-outline-coffee" onclick="setExactCash()">Uang Pas</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addCash(10000)">+10rb</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addCash(20000)">+20rb</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addCash(50000)">+50rb</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addCash(100000)">+100rb</button>
                        </div>

                        <!-- Kembalian Display Box -->
                        <div class="p-3 bg-coffee-cream rounded-4 text-center mb-2">
                            <span class="text-muted small d-block">Uang Kembalian:</span>
                            <div class="h3 fw-semibold my-1 tabular-nums" id="cashChangeDisplay">Rp 0</div>
                            <span class="small text-danger fw-semibold d-none" id="cashShortageAlert" role="status">
                                <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i> Uang pembayaran masih kurang.
                            </span>
                        </div>
                    </div>

                    <!-- QRIS Tab -->
                    <div class="tab-pane fade" id="content-qris" role="tabpanel" aria-labelledby="tab-qris">
                        <div class="p-3 bg-coffee-cream rounded-4 text-center mb-3">
                            <div class="fs-1 text-primary mb-1"><i class="bi bi-qr-code" aria-hidden="true"></i></div>
                            <h3 class="h6 fw-semibold text-dark mb-0"><?= $e($settings['qris_account_name']) ?></h3>
                            <span class="font-monospace small text-muted">NMID: <?= $e($settings['qris_nmid']) ?></span>
                            <div class="mt-2 text-center text-muted small">
                                Tunjukkan QRIS gerai kepada pelanggan sebesar <strong class="text-dark tabular-nums"><span id="qrisTotalSpan">Rp 0</span></strong>.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="qrisRefInput" class="form-label small fw-medium">Kode Referensi / RRN Pembayaran (Opsional)</label>
                            <input type="text" id="qrisRefInput" class="form-control" placeholder="Contoh: 20261027123456">
                        </div>

                        <div class="form-check p-3 cd-chip-warning rounded-4 d-flex align-items-start gap-2">
                            <input class="form-check-input ms-0 mt-1 flex-shrink-0" type="checkbox" id="qrisConfirmCheck">
                            <label class="form-check-label small fw-medium text-dark" for="qrisConfirmCheck">
                                Saya telah memverifikasi pembayaran berhasil masuk di aplikasi merchant.
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="button" class="btn btn-coffee fw-semibold" id="btnSubmitPayment" onclick="processCheckout()">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i> Selesaikan Transaksi &amp; Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sukses & Cetak Struk -->
<div class="modal fade" id="modalSuccessReceipt" tabindex="-1" data-bs-backdrop="static" aria-labelledby="modalSuccessTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="text-success fs-1 mb-2">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            </div>
            <h2 class="h4 fw-semibold text-dark mb-1" id="modalSuccessTitle">Transaksi Berhasil</h2>
            <p class="text-muted small mb-3 font-monospace" id="successSaleNumber">No. Struk: TRX-XXX</p>

            <div class="p-3 bg-coffee-cream rounded-4 mb-4 text-start">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Total Pembayaran:</span>
                    <strong class="text-dark tabular-nums" id="successTotal">Rp 0</strong>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Metode:</span>
                    <strong class="text-uppercase text-dark" id="successMethod">CASH</strong>
                </div>
                <div class="d-flex justify-content-between small text-muted" id="successChangeRow">
                    <span>Kembalian:</span>
                    <strong class="text-success tabular-nums" id="successChange">Rp 0</strong>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="#" id="linkPrintReceipt" target="_blank" class="btn btn-coffee">
                    <i class="bi bi-printer" aria-hidden="true"></i> Cetak Struk Kasir
                </a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="resetPos()">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>

<!-- POS Interactive JavaScript Engine -->
<script>
let cart = [];
let currentPaymentMethod = 'cash';
let currentCategory = 'all';
let idempotencyKey = '';

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function showPosError(msg) {
    const banner = document.getElementById('posErrorBanner');
    const text = document.getElementById('posErrorText');
    if (banner && text) {
        text.textContent = msg;
        banner.classList.remove('d-none');
        banner.classList.add('d-flex');
    }
}

function hidePosError() {
    const banner = document.getElementById('posErrorBanner');
    if (banner) {
        banner.classList.add('d-none');
        banner.classList.remove('d-flex');
    }
}

function showPaymentError(msg) {
    const box = document.getElementById('paymentModalError');
    const text = document.getElementById('paymentModalErrorText');
    if (box && text) {
        text.textContent = msg;
        box.classList.remove('d-none');
        box.classList.add('d-flex');
    }
}

function hidePaymentError() {
    const box = document.getElementById('paymentModalError');
    if (box) {
        box.classList.add('d-none');
        box.classList.remove('d-flex');
    }
}

function generateIdempotencyKey() {
    return 'idemp_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
}

function openMobileCart() {
    document.getElementById('posCartSection').classList.add('mobile-open');
}

function closeMobileCart() {
    document.getElementById('posCartSection').classList.remove('mobile-open');
}

function applyProductFilters() {
    const searchInput = document.getElementById('posSearchInput');
    const q = searchInput.value.toLowerCase().trim();
    const clearBtn = document.getElementById('clearSearchBtn');
    if (clearBtn) {
        clearBtn.classList.toggle('d-none', q === '');
    }

    const items = document.querySelectorAll('.product-item');
    let visibleCount = 0;
    items.forEach(it => {
        const matchesCat = currentCategory === 'all' || it.dataset.cat === currentCategory;
        const matchesSearch = q === '' || it.dataset.name.includes(q) || it.dataset.sku.includes(q);
        if (matchesCat && matchesSearch) {
            it.classList.remove('d-none');
            visibleCount++;
        } else {
            it.classList.add('d-none');
        }
    });

    const emptyMsg = document.getElementById('emptySearchMsg');
    if (emptyMsg) {
        emptyMsg.classList.toggle('d-none', visibleCount > 0);
    }
}

function selectCategory(catId, btn) {
    currentCategory = String(catId);
    document.querySelectorAll('.cat-btn').forEach(b => {
        b.classList.remove('active', 'btn-coffee');
        b.classList.add('btn-outline-coffee');
        b.setAttribute('aria-pressed', 'false');
    });
    btn.classList.add('active', 'btn-coffee');
    btn.classList.remove('btn-outline-coffee');
    btn.setAttribute('aria-pressed', 'true');

    applyProductFilters();
}

function filterProducts() {
    applyProductFilters();
}

function clearPosSearch() {
    document.getElementById('posSearchInput').value = '';
    applyProductFilters();
}

function resetPosFilters() {
    document.getElementById('posSearchInput').value = '';
    const allBtn = document.querySelector('.cat-btn[data-cat="all"]');
    if (allBtn) {
        selectCategory('all', allBtn);
    } else {
        currentCategory = 'all';
        applyProductFilters();
    }
}

function onProductCardClick(product) {
    hidePosError();
    if (product.product_type === 'packaged') {
        const maxStock = parseFloat(product.packaged_stock);
        if (maxStock <= 0) {
            showPosError(`Stok produk kemasan "${product.name}" telah habis.`);
            return;
        }
        addToCart(product.id, null, product.name, null, parseFloat(product.base_price), '', maxStock);
        return;
    }

    if (product.variants && product.variants.length > 1) {
        document.getElementById('modalVariantProdName').textContent = product.name;
        document.getElementById('modalVariantProdCat').textContent = product.category_name;
        document.getElementById('modalVariantNotes').value = '';

        const list = document.getElementById('modalVariantList');
        list.innerHTML = '';
        product.variants.forEach(v => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-outline-coffee text-start p-3 d-flex justify-content-between align-items-center';
            btn.innerHTML = `
                <span class="fw-semibold">${escapeHtml(v.variant_name)}</span>
                <span class="fw-semibold text-primary tabular-nums">Rp ${Number(v.price).toLocaleString('id-ID')}</span>
            `;
            btn.onclick = () => {
                const notes = document.getElementById('modalVariantNotes').value;
                addToCart(product.id, v.id, product.name, v.variant_name, parseFloat(v.price), notes, null);
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSelectVariant')).hide();
            };
            list.appendChild(btn);
        });

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSelectVariant'));
        modal.show();
    } else {
        const v = product.variants[0] || null;
        const price = v ? parseFloat(v.price) : parseFloat(product.base_price);
        const vName = v ? v.variant_name : null;
        addToCart(product.id, v ? v.id : null, product.name, vName, price, '', null);
    }
}

function addToCart(productId, variantId, productName, variantName, unitPrice, notes, maxStock = null) {
    const existingIndex = cart.findIndex(c => c.product_id === productId && c.variant_id === variantId && c.notes === notes);

    if (existingIndex > -1) {
        const item = cart[existingIndex];
        if (item.max_stock !== null && item.quantity + 1 > item.max_stock) {
            showPosError(`Stok produk '${productName}' hanya tersisa ${item.max_stock} unit.`);
            return;
        }
        item.quantity += 1;
    } else {
        if (maxStock !== null && maxStock < 1) {
            showPosError(`Stok produk '${productName}' tidak mencukupi.`);
            return;
        }
        cart.push({
            product_id: productId,
            variant_id: variantId,
            product_name: productName,
            variant_name: variantName,
            unit_price: unitPrice,
            quantity: 1,
            notes: notes,
            max_stock: maxStock
        });
    }

    renderCart();
}

function updateQty(index, change) {
    hidePosError();
    const item = cart[index];
    if (!item) return;
    const nextQty = item.quantity + change;
    if (change > 0 && item.max_stock !== null && nextQty > item.max_stock) {
        showPosError(`Stok produk '${item.product_name}' hanya tersisa ${item.max_stock} unit.`);
        return;
    }
    item.quantity = nextQty;
    if (item.quantity <= 0) {
        cart.splice(index, 1);
    }
    renderCart();
}

function removeCartItem(index) {
    cart.splice(index, 1);
    renderCart();
}

function clearCart() {
    cart = [];
    document.getElementById('customerNameInput').value = 'Pelanggan Umum';
    document.getElementById('discountInput').value = 0;
    closeMobileCart();
    renderCart();
}

function renderCart() {
    const list = document.getElementById('cartItemsList');
    const countBadge = document.getElementById('cartItemCount');
    const mobileBadge = document.getElementById('mobileCartCountBadge');
    const mobileBar = document.getElementById('mobileCartBar');

    if (cart.length === 0) {
        list.innerHTML = `
            <div class="text-center py-5 text-muted" id="emptyCartMsg">
                <i class="bi bi-bag-x fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <p class="mb-0 small">Keranjang masih kosong. Pilih menu di sebelah kiri untuk menambahkan pesanan.</p>
            </div>
        `;
        countBadge.textContent = '0 item';
        if (mobileBadge) mobileBadge.textContent = '0 item';
        if (mobileBar) mobileBar.classList.add('d-none');
        document.getElementById('btnPay').disabled = true;
        renderCartSummary();
        return;
    }

    if (mobileBar) mobileBar.classList.remove('d-none');
    document.getElementById('btnPay').disabled = false;
    let totalItems = 0;
    let html = '';

    cart.forEach((item, idx) => {
        totalItems += item.quantity;
        const subtotal = item.quantity * item.unit_price;
        const safeName = escapeHtml(item.product_name);

        html += `
            <div class="card p-2 mb-2 border bg-coffee-cream rounded-3 shadow-none">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold text-dark small text-truncate">${safeName}</div>
                        ${item.variant_name ? `<span class="badge bg-white text-dark border" style="font-size: 0.72rem;">${escapeHtml(item.variant_name)}</span>` : ''}
                        ${item.notes ? `<div class="text-muted mt-1" style="font-size: 0.75rem;">${escapeHtml(item.notes)}</div>` : ''}
                        <div class="text-primary fw-semibold small mt-1 tabular-nums">Rp ${Number(item.unit_price).toLocaleString('id-ID')}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="fw-semibold text-dark small mb-1 tabular-nums">Rp ${Number(subtotal).toLocaleString('id-ID')}</div>
                        <div class="d-inline-flex align-items-center gap-1" role="group" aria-label="Atur jumlah ${safeName}">
                            <button type="button" class="btn btn-sm btn-outline-secondary px-2 bg-white" style="min-width: 36px; min-height: 36px; border-radius: 10px;" aria-label="Kurangi jumlah ${safeName}" onclick="updateQty(${idx}, -1)">-</button>
                            <span class="px-2 fw-semibold text-dark tabular-nums" aria-label="Jumlah">${item.quantity}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary px-2 bg-white" style="min-width: 36px; min-height: 36px; border-radius: 10px;" aria-label="Tambah jumlah ${safeName}" onclick="updateQty(${idx}, 1)">+</button>
                            <button type="button" class="btn btn-sm btn-outline-danger px-2 bg-white" style="min-width: 36px; min-height: 36px; border-radius: 10px;" aria-label="Hapus ${safeName}" onclick="removeCartItem(${idx})"><i class="bi bi-trash" aria-hidden="true"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    list.innerHTML = html;
    countBadge.textContent = `${totalItems} item`;
    if (mobileBadge) mobileBadge.textContent = `${totalItems} item`;
    renderCartSummary();
}

function calculateSubtotal() {
    return cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
}

function renderCartSummary() {
    const subtotal = calculateSubtotal();
    const discount = Math.min(subtotal, Math.max(0, parseFloat(document.getElementById('discountInput').value || 0)));
    const total = Math.max(0, subtotal - discount);

    document.getElementById('displaySubtotal').textContent = 'Rp ' + Math.round(subtotal).toLocaleString('id-ID');
    document.getElementById('displayTotal').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    const mobileTotal = document.getElementById('mobileCartTotalDisplay');
    if (mobileTotal) mobileTotal.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    return { subtotal, discount, total };
}

function openPaymentModal() {
    if (cart.length === 0) return;

    hidePaymentError();
    const { total } = renderCartSummary();
    idempotencyKey = generateIdempotencyKey();

    document.getElementById('payModalTotal').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    document.getElementById('qrisTotalSpan').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    document.getElementById('cashGivenInput').value = total;
    document.getElementById('qrisRefInput').value = '';
    document.getElementById('qrisConfirmCheck').checked = false;

    calculateChange();
    setPaymentMethod('cash');

    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPayment'));
    modal.show();
}

function setPaymentMethod(method) {
    currentPaymentMethod = method;
    hidePaymentError();
    const btnSubmit = document.getElementById('btnSubmitPayment');
    if (method === 'cash') {
        calculateChange();
    } else {
        btnSubmit.disabled = false;
    }
}

function setExactCash() {
    const { total } = renderCartSummary();
    document.getElementById('cashGivenInput').value = total;
    calculateChange();
}

function addCash(amount) {
    const cur = parseFloat(document.getElementById('cashGivenInput').value || 0);
    document.getElementById('cashGivenInput').value = cur + amount;
    calculateChange();
}

function calculateChange() {
    const { total } = renderCartSummary();
    const given = parseFloat(document.getElementById('cashGivenInput').value || 0);
    const diff = given - total;

    const changeDisplay = document.getElementById('cashChangeDisplay');
    const alertBox = document.getElementById('cashShortageAlert');
    const btnSubmit = document.getElementById('btnSubmitPayment');

    if (diff < 0) {
        changeDisplay.textContent = 'Rp 0';
        changeDisplay.className = 'h3 fw-semibold my-1 tabular-nums text-danger';
        alertBox.classList.remove('d-none');
        btnSubmit.disabled = true;
    } else {
        changeDisplay.textContent = 'Rp ' + Math.round(diff).toLocaleString('id-ID');
        changeDisplay.className = 'h3 fw-semibold my-1 tabular-nums text-success';
        alertBox.classList.add('d-none');
        btnSubmit.disabled = false;
    }
}

async function processCheckout() {
    if (cart.length === 0) return;

    hidePaymentError();
    const { discount, total } = renderCartSummary();
    const customerName = document.getElementById('customerNameInput').value.trim() || 'Pelanggan Umum';

    let amountPaid = total;
    let referenceNo = '';

    if (currentPaymentMethod === 'cash') {
        amountPaid = parseFloat(document.getElementById('cashGivenInput').value || 0);
        if (amountPaid < total) {
            showPaymentError('Uang tunai yang diterima masih kurang dari total tagihan.');
            return;
        }
    } else {
        const verified = document.getElementById('qrisConfirmCheck').checked;
        if (!verified) {
            showPaymentError('Centang konfirmasi verifikasi pembayaran QRIS terlebih dahulu.');
            return;
        }
        referenceNo = document.getElementById('qrisRefInput').value.trim();
    }

    const payload = {
        _csrf_token: window.getCsrfToken(),
        idempotency_key: idempotencyKey,
        customer_name: customerName,
        payment_method: currentPaymentMethod,
        discount_amount: discount,
        amount_paid: amountPaid,
        reference_no: referenceNo,
        items: cart.map(item => ({
            product_id: item.product_id,
            variant_id: item.variant_id,
            quantity: item.quantity,
            notes: item.notes
        }))
    };

    const btn = document.getElementById('btnSubmitPayment');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memproses transaksi...';

    try {
        const response = await fetch('/pos/checkout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': window.getCsrfToken()
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (result.success && result.sale) {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPayment')).hide();

            const sale = result.sale;
            document.getElementById('successSaleNumber').textContent = 'No. Struk: ' + sale.sale_number;
            document.getElementById('successTotal').textContent = 'Rp ' + Number(sale.total_amount).toLocaleString('id-ID');
            document.getElementById('successMethod').textContent = sale.payment_method;

            const changeRow = document.getElementById('successChangeRow');
            if (sale.payment_method === 'cash') {
                changeRow.classList.remove('d-none');
                const change = sale.payment ? sale.payment.change_due : 0;
                document.getElementById('successChange').textContent = 'Rp ' + Number(change).toLocaleString('id-ID');
            } else {
                changeRow.classList.add('d-none');
            }

            document.getElementById('linkPrintReceipt').href = result.receipt_url;

            const succModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSuccessReceipt'));
            succModal.show();

            window.open(result.receipt_url, '_blank', 'width=420,height=600');
            clearCart();
        } else {
            showPaymentError(result.message || 'Transaksi gagal diproses.');
        }
    } catch (err) {
        showPaymentError('Koneksi gagal. Periksa jaringan dan server Anda.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2-circle" aria-hidden="true"></i> Selesaikan Transaksi &amp; Cetak';
    }
}

function resetPos() {
    clearCart();
}
</script>
