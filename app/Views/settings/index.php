<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card card-coffee p-4">
            <div class="pb-3 border-bottom mb-4">
                <h4 class="fw-bold text-dark mb-1">Konfigurasi Toko & Perangkat Kasir</h4>
                <p class="text-muted small mb-0">Atur profil gerai Street Coffee, format struk printer thermal, dan informasi QRIS statis.</p>
            </div>

            <form action="/settings/update" method="POST">
                <?= $csrfField() ?>

                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shop me-1 text-coffee-brown"></i> Profil Gerai Kedai Kopi</h6>
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Usaha / Gerai</label>
                        <input type="text" name="store_name" class="form-control" value="<?= $e($settings['store_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Slogan / Tagline</label>
                        <input type="text" name="store_tagline" class="form-control" value="<?= $e($settings['store_tagline']) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Alamat Lengkap</label>
                        <input type="text" name="store_address" class="form-control" value="<?= $e($settings['store_address']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">No. Telepon / WhatsApp</label>
                        <input type="text" name="store_phone" class="form-control" value="<?= $e($settings['store_phone']) ?>" required>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-printer me-1 text-coffee-brown"></i> Format Printer Thermal Struk Kasir</h6>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ukuran Lebar Kertas Printer</label>
                        <select name="paper_size" class="form-select">
                            <option value="58mm" <?= $settings['paper_size'] === '58mm' ? 'selected' : '' ?>>58 mm (Printer Kasir Portable / Bluetooth)</option>
                            <option value="80mm" <?= $settings['paper_size'] === '80mm' ? 'selected' : '' ?>>80 mm (Printer Desktop POS Standar)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Pesan Penutup Struk (Footer)</label>
                        <textarea name="receipt_footer" class="form-control" rows="2"><?= $e($settings['receipt_footer']) ?></textarea>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-qr-code me-1 text-primary"></i> Pengaturan QRIS Statis Merchant</h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Akun Merchant QRIS</label>
                        <input type="text" name="qris_account_name" class="form-control" value="<?= $e($settings['qris_account_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">NMID QRIS</label>
                        <input type="text" name="qris_nmid" class="form-control font-monospace" value="<?= $e($settings['qris_nmid']) ?>" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-coffee px-4">
                        <i class="bi bi-save me-1"></i> Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
