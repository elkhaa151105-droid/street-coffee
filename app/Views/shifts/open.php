<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card card-coffee p-4">
            <div class="text-center mb-4 pb-2 border-bottom">
                <div class="fs-1 text-coffee-brown mb-2"><i class="bi bi-cash-coin"></i></div>
                <h4 class="fw-bold text-dark mb-1">Buka Shift Kasir Baru</h4>
                <p class="text-muted small mb-0">Hitung uang tunai di laci kasir dan masukkan sebagai modal kas awal.</p>
            </div>

            <form action="/shifts/open" method="POST">
                <?= $csrfField() ?>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kasir Bertugas</label>
                    <input type="text" class="form-control bg-light" value="<?= $e($authUser['name']) ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal & Waktu</label>
                    <input type="text" class="form-control bg-light" value="<?= date('d M Y, H:i') ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Modal Kas Awal di Laci (Rp)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light fw-bold">Rp</span>
                        <input type="number" name="opening_cash" class="form-control fw-bold fs-4 text-end" placeholder="Contoh: 200000" min="0" step="5000" required autofocus>
                    </div>
                    <div class="form-text small">Masukkan total uang pecahan kecil untuk kembalian awal.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Catatan Buka Shift (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Catatan kondisi laci atau serah terima..."></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-coffee btn-lg py-3 fw-bold shadow">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Buka Shift & Mulai Transaksi
                    </button>
                    <a href="/dashboard" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
