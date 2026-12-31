<form action="/login" method="POST">
    <?= $csrfField() ?>

    <div class="mb-3">
        <label for="username" class="form-label fw-medium text-dark small mb-1">Username</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" autocomplete="username" required autofocus value="<?= $e($_POST['username'] ?? '') ?>">
    </div>

    <div class="mb-4">
        <label for="password" class="form-label fw-medium text-dark small mb-1">Password</label>
        <div class="input-group">
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
            <button class="btn btn-outline-secondary" style="border-top-left-radius: 0; border-bottom-left-radius: 0;" type="button" id="togglePasswordBtn" onclick="toggleLoginPass()" aria-label="Tampilkan password" aria-pressed="false">
                <i class="bi bi-eye" id="togglePasswordIcon" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-coffee w-100 mb-3">
        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk ke Sistem
    </button>
</form>

<div class="bg-coffee-cream rounded-4 p-3 mt-2">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <span class="fw-semibold small text-dark"><i class="bi bi-info-circle text-primary me-1" aria-hidden="true"></i> Akun Demo Cepat</span>
        <span class="text-muted" style="font-size: 0.78rem;">Klik untuk isi otomatis</span>
    </div>
    <div class="d-grid gap-2 d-sm-flex">
        <button type="button" class="btn btn-outline-coffee flex-fill text-start justify-content-start px-3" onclick="fillDemoLogin('owner', 'owner123')">
            <div>
                <div class="fw-semibold" style="font-size: 0.85rem;">Owner</div>
                <div class="text-muted" style="font-size: 0.75rem;">owner / owner123</div>
            </div>
        </button>
        <button type="button" class="btn btn-outline-coffee flex-fill text-start justify-content-start px-3" onclick="fillDemoLogin('kasir', 'kasir123')">
            <div>
                <div class="fw-semibold" style="font-size: 0.85rem;">Kasir</div>
                <div class="text-muted" style="font-size: 0.75rem;">kasir / kasir123</div>
            </div>
        </button>
    </div>
</div>

<script>
function toggleLoginPass() {
    const input = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIcon');
    const btn = document.getElementById('togglePasswordBtn');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
        btn.setAttribute('aria-label', 'Sembunyikan password');
        btn.setAttribute('aria-pressed', 'true');
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
        btn.setAttribute('aria-label', 'Tampilkan password');
        btn.setAttribute('aria-pressed', 'false');
    }
}

function fillDemoLogin(user, pass) {
    document.getElementById('username').value = user;
    document.getElementById('password').value = pass;
}
</script>
