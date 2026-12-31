<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-6">
        <div class="card card-coffee p-4">
            <div class="text-center mb-4 pb-2 border-bottom">
                <div class="fs-1 text-danger mb-2"><i class="bi bi-lock-fill"></i></div>
                <h4 class="fw-bold text-dark mb-1">Tutup Shift Kasir #<?= $shift['id'] ?></h4>
                <p class="text-muted small mb-0">Hitung seluruh uang fisik di laci kasir dan cocokkan dengan data sistem.</p>
            </div>

            <!-- Shift Summary Box -->
            <div class="p-3 bg-light rounded-3 border mb-4">
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Kasir:</span>
                    <strong class="text-dark"><?= $e($shift['user_name']) ?></strong>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Waktu Mulai:</span>
                    <strong class="text-dark"><?= $formatDate($shift['start_time']) ?></strong>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Modal Kas Awal:</span>
                    <strong class="text-dark"><?= $formatRupiah($shift['opening_cash']) ?></strong>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Total Penjualan Tunai:</span>
                    <strong class="text-success">+<?= $formatRupiah($shift['cash_sales']) ?></strong>
                </div>
                <?php if ((float)$shift['cash_out'] > 0): ?>
                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>Pengeluaran dari Laci:</span>
                        <strong class="text-danger">-<?= $formatRupiah($shift['cash_out']) ?></strong>
                    </div>
                <?php endif; ?>
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Penjualan QRIS (Non-Laci):</span>
                    <strong class="text-primary"><?= $formatRupiah($shift['qris_sales']) ?></strong>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark">Kas yang Diharapkan di Laci:</span>
                    <h4 class="fw-bold text-coffee-brown mb-0"><?= $formatRupiah($expectedCash) ?></h4>
                </div>
            </div>

            <form action="/shifts/close" method="POST">
                <?= $csrfField() ?>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Total Uang Tunai Fisik Aktual di Laci (Rp)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light fw-bold">Rp</span>
                        <input type="number" name="actual_cash" id="actualCashInput" class="form-control fw-bold fs-4 text-end" placeholder="0" min="0" step="1000" required autofocus oninput="calcShiftDiff()">
                    </div>
                </div>

                <!-- Live Difference Alert -->
                <div class="p-3 bg-light rounded-3 border text-center mb-3">
                    <span class="text-muted small d-block">Perkiraan Selisih Kas:</span>
                    <h4 class="fw-bold my-1" id="shiftDiffDisplay">Rp 0</h4>
                    <span class="small text-muted" id="shiftDiffStatus">Kas Seimbang</span>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Catatan Penutupan Shift (Wajib jika ada selisih)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Keterangan alasan selisih atau catatan serah terima kas..."></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-danger btn-lg py-3 fw-bold shadow" onclick="return confirm('Apakah Anda yakin ingin menutup shift ini? Shift yang ditutup tidak dapat dibuka kembali.')">
                        <i class="bi bi-lock-fill me-1"></i> Konfirmasi & Tutup Shift
                    </button>
                    <a href="/shifts" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const expectedCash = <?= (float)$expectedCash ?>;

function calcShiftDiff() {
    const act = parseFloat(document.getElementById('actualCashInput').value || 0);
    const diff = act - expectedCash;
    const diffDisplay = document.getElementById('shiftDiffDisplay');
    const diffStatus = document.getElementById('shiftDiffStatus');

    if (diff === 0) {
        diffDisplay.textContent = 'Rp 0';
        diffDisplay.className = 'fw-bold my-1 text-success';
        diffStatus.textContent = 'Kas Pas / Seimbang';
    } else if (diff > 0) {
        diffDisplay.textContent = '+Rp ' + Math.round(diff).toLocaleString('id-ID');
        diffDisplay.className = 'fw-bold my-1 text-info';
        diffStatus.textContent = 'Kelebihan Kas Fisik';
    } else {
        diffDisplay.textContent = '-Rp ' + Math.round(Math.abs(diff)).toLocaleString('id-ID');
        diffDisplay.className = 'fw-bold my-1 text-danger';
        diffStatus.textContent = 'Kekurangan Kas Fisik!';
    }
}
</script>
