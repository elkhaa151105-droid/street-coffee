<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#960B0E">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Warkop Suganda">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
    <title><?= isset($title) ? $e($title) . ' - ' : '' ?>Warkop Suganda POS</title>

    <!-- PWA Manifest & Icons -->
    <?php $iconVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/icons/icon-192.png') ?: '1'; ?>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="/assets/icons/icon-192.png?v=<?= $iconVer ?>">
    <link rel="apple-touch-icon" href="/assets/icons/icon-192.png?v=<?= $iconVer ?>">

    <!-- Google Fonts: Figtree & Inter (Clearday) + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@500;600&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Clearday Theme Styles -->
    <?php $cssVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/css/style.css') ?: '1'; ?>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= $cssVer ?>">
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <div id="offline-banner" role="status" aria-live="polite">
        <i class="bi bi-wifi-off me-1" aria-hidden="true"></i> Anda sedang offline. Fitur transaksi kasir memerlukan koneksi server.
    </div>

    <!-- PWA Update Available Banner -->
    <div id="sw-update-banner" class="d-none bg-dark text-white px-3 py-2" role="status" aria-live="polite">
        <div class="d-flex align-items-center justify-content-between gap-2 small">
            <span><i class="bi bi-arrow-repeat text-warning me-1" aria-hidden="true"></i> Pembaruan aplikasi tersedia.</span>
            <button type="button" id="sw-update-btn" class="btn btn-sm btn-warning fw-semibold py-1 px-3">Perbarui</button>
        </div>
    </div>

    <!-- Mobile Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

    <div class="app-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="app-sidebar d-flex flex-column" id="app-sidebar" aria-label="Menu samping">
            <div class="brand-header d-flex align-items-center justify-content-between gap-2">
                <div class="min-w-0">
                    <?php $logoVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/img/logo-suganda.png') ?: '1'; ?>
                    <img src="/assets/img/logo-suganda.png?v=<?= $logoVer ?>" alt="Warung Kopi Suganda" width="168" height="34" class="brand-logo-img">
                    <p class="brand-tagline text-truncate mt-1">POS &amp; Operasional</p>
                </div>
                <button class="btn btn-outline-secondary btn-icon-target d-lg-none" id="sidebar-close" type="button" aria-label="Tutup menu navigasi">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <?php
            $currentUri = $_SERVER['REQUEST_URI'] ?? '';
            $isOwner = $authUser && $authUser['role'] === 'owner';
            ?>
            <nav class="flex-grow-1 overflow-y-auto py-2" aria-label="Navigasi utama">
                <div class="<?= !$isOwner ? 'd-none d-lg-block' : '' ?>">
                    <div class="nav-heading">Utama</div>
                    <a href="/dashboard" class="nav-link <?= str_starts_with($currentUri, '/dashboard') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/dashboard') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
                    </a>
                    <a href="/pos" class="nav-link <?= str_starts_with($currentUri, '/pos') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/pos') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-cart3" aria-hidden="true"></i> Kasir / POS
                    </a>
                    <a href="/shifts" class="nav-link <?= str_starts_with($currentUri, '/shifts') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/shifts') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-clock-history" aria-hidden="true"></i> Shift Kas
                    </a>
                    <a href="/expenses" class="nav-link <?= str_starts_with($currentUri, '/expenses') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/expenses') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-cash-stack" aria-hidden="true"></i> Pengeluaran
                    </a>
                </div>

                <?php if (!$isOwner): ?>
                    <div class="d-lg-none px-3 py-3 text-muted small">
                        Akses cepat POS, Dashboard, Shift, dan Biaya tersedia pada bilah navigasi bawah.
                    </div>
                <?php endif; ?>

                <?php if ($isOwner): ?>
                    <div class="nav-heading">Master Data</div>
                    <a href="/categories" class="nav-link <?= str_starts_with($currentUri, '/categories') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/categories') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-tags" aria-hidden="true"></i> Kategori Menu
                    </a>
                    <a href="/products" class="nav-link <?= str_starts_with($currentUri, '/products') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/products') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-cup-hot" aria-hidden="true"></i> Produk &amp; Varian
                    </a>
                    <a href="/ingredients" class="nav-link <?= str_starts_with($currentUri, '/ingredients') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/ingredients') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-box-seam" aria-hidden="true"></i> Bahan Baku
                    </a>
                    <a href="/recipes" class="nav-link <?= str_starts_with($currentUri, '/recipes') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/recipes') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-journal-text" aria-hidden="true"></i> Resep &amp; HPP
                    </a>
                    <a href="/suppliers" class="nav-link <?= str_starts_with($currentUri, '/suppliers') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/suppliers') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-truck" aria-hidden="true"></i> Pemasok
                    </a>

                    <div class="nav-heading">Persediaan &amp; Pembelian</div>
                    <a href="/inventory" class="nav-link <?= str_starts_with($currentUri, '/inventory') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/inventory') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-boxes" aria-hidden="true"></i> Stok &amp; Penyesuaian
                    </a>
                    <a href="/purchases" class="nav-link <?= str_starts_with($currentUri, '/purchases') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/purchases') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-bag-plus" aria-hidden="true"></i> Pembelian Bahan
                    </a>

                    <div class="nav-heading">Laporan &amp; Pengaturan</div>
                    <a href="/reports/sales" class="nav-link <?= str_starts_with($currentUri, '/reports/sales') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/reports/sales') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-receipt" aria-hidden="true"></i> Laporan Penjualan
                    </a>
                    <a href="/reports/inventory" class="nav-link <?= str_starts_with($currentUri, '/reports/inventory') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/reports/inventory') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-clipboard-data" aria-hidden="true"></i> Laporan Stok
                    </a>
                    <a href="/reports/finance" class="nav-link <?= str_starts_with($currentUri, '/reports/finance') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/reports/finance') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-graph-up-arrow" aria-hidden="true"></i> Laporan Laba Rugi
                    </a>
                    <a href="/users" class="nav-link <?= str_starts_with($currentUri, '/users') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/users') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-people" aria-hidden="true"></i> Pengguna Kasir
                    </a>
                    <a href="/settings" class="nav-link <?= str_starts_with($currentUri, '/settings') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/settings') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-gear" aria-hidden="true"></i> Konfigurasi Toko
                    </a>
                    <a href="/audit-logs" class="nav-link <?= str_starts_with($currentUri, '/audit-logs') ? 'active' : '' ?>" <?= str_starts_with($currentUri, '/audit-logs') ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-shield-check" aria-hidden="true"></i> Audit Log
                    </a>
                <?php endif; ?>
            </nav>

            <!-- Install PWA Banner inside Sidebar (single install trigger) -->
            <div class="px-3 pb-3">
                <button type="button" class="btn btn-sm pwa-install-btn w-100 py-2 d-none js-pwa-install-btn">
                    <i class="bi bi-download me-1" aria-hidden="true"></i> Install Aplikasi PWA
                </button>
            </div>

            <!-- User Info in Sidebar Footer -->
            <div class="p-3 sidebar-footer">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="min-w-0">
                        <div class="fw-semibold text-dark small text-truncate"><?= $e($authUser['name'] ?? 'User') ?></div>
                        <span class="badge <?= ($authUser['role'] ?? '') === 'owner' ? 'badge-role-owner' : 'badge-role-kasir' ?> text-capitalize mt-1" style="font-size: 0.75rem;">
                            <?= $e($authUser['role'] ?? '') ?>
                        </span>
                    </div>
                    <form action="/logout" method="POST" class="m-0">
                        <?= $csrfField() ?>
                        <button type="submit" class="btn btn-outline-secondary btn-icon-target" aria-label="Keluar dari akun" title="Logout">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="app-main">
            <!-- Topbar Header -->
            <header class="app-topbar">
                <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1 overflow-hidden">
                    <img src="/assets/icons/icon-192.png?v=<?= $iconVer ?>" alt="Warung Kopi Suganda" width="30" height="30" class="topbar-logo-icon d-lg-none">
                    <div class="min-w-0 flex-grow-1 overflow-hidden">
                        <span class="app-topbar-title d-block text-truncate"><?= $e($title ?? 'Warkop Suganda POS') ?></span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <!-- Shift Status indicator -->
                    <?php
                    $activeShift = \App\Models\Shift::getActiveShift();
                    ?>
                    <?php if ($activeShift): ?>
                        <a href="/shifts" class="cd-chip cd-chip-success text-decoration-none text-nowrap" style="min-height: 36px;">
                            <span class="cd-status-dot" aria-hidden="true"></span>
                            <span class="d-none d-sm-inline">Shift Terbuka </span>#<?= $activeShift['id'] ?>
                        </a>
                    <?php else: ?>
                        <a href="/shifts/open" class="cd-chip cd-chip-warning text-decoration-none text-nowrap" style="min-height: 36px;">
                            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline">Belum Buka Shift</span>
                            <span class="d-sm-none">Shift</span>
                        </a>
                    <?php endif; ?>

                    <span class="cd-chip cd-chip-tray d-none d-md-inline-flex text-nowrap" style="min-height: 36px;">
                        <i class="bi bi-calendar3 text-primary" aria-hidden="true"></i> <?= date('d M Y') ?>
                    </span>
                </div>
            </header>

            <!-- Flashes & Notifications -->
            <?php if (!empty($flashes)): ?>
                <div class="container-fluid px-3 px-md-4 pt-3">
                    <?php foreach ($flashes as $type => $messages): ?>
                        <?php
                        $alertClass = match($type) {
                            'success' => 'alert-success',
                            'error', 'danger' => 'alert-danger',
                            'warning' => 'alert-warning',
                            default => 'alert-info'
                        };
                        $alertIcon = match($type) {
                            'success' => 'bi-check-circle-fill',
                            'error', 'danger' => 'bi-exclamation-octagon-fill',
                            'warning' => 'bi-exclamation-triangle-fill',
                            default => 'bi-info-circle-fill'
                        };
                        ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="alert <?= $alertClass ?> alert-dismissible fade show border-0 rounded-4 d-flex align-items-center gap-2 mb-2" role="alert">
                                <i class="bi <?= $alertIcon ?> fs-5" aria-hidden="true"></i>
                                <div class="flex-grow-1"><?= $e($msg) ?></div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Page Body Content -->
            <main id="main-content" tabindex="-1" class="flex-grow-1 p-3 p-md-4">
                <?= $content ?>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar -->
    <nav class="mobile-bottom-nav" aria-label="Navigasi cepat">
        <a href="/pos" class="text-decoration-none <?= str_starts_with($currentUri, '/pos') ? 'is-active' : '' ?>" <?= str_starts_with($currentUri, '/pos') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-cart3 fs-5" aria-hidden="true"></i>
            <span style="font-size: 0.72rem;">POS</span>
        </a>
        <a href="/dashboard" class="text-decoration-none <?= str_starts_with($currentUri, '/dashboard') ? 'is-active' : '' ?>" <?= str_starts_with($currentUri, '/dashboard') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-speedometer2 fs-5" aria-hidden="true"></i>
            <span style="font-size: 0.72rem;">Dashboard</span>
        </a>
        <a href="/shifts" class="text-decoration-none <?= str_starts_with($currentUri, '/shifts') ? 'is-active' : '' ?>" <?= str_starts_with($currentUri, '/shifts') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-clock-history fs-5" aria-hidden="true"></i>
            <span style="font-size: 0.72rem;">Shift</span>
        </a>
        <a href="/expenses" class="text-decoration-none <?= str_starts_with($currentUri, '/expenses') ? 'is-active' : '' ?>" <?= str_starts_with($currentUri, '/expenses') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-cash-stack fs-5" aria-hidden="true"></i>
            <span style="font-size: 0.72rem;">Biaya</span>
        </a>
        <button type="button" id="mobile-menu-trigger" aria-expanded="false" aria-controls="app-sidebar" aria-label="<?= $isOwner ? 'Buka menu lengkap' : 'Buka info akun dan aplikasi' ?>">
            <i class="bi <?= $isOwner ? 'bi-list' : 'bi-person-circle' ?> fs-5" aria-hidden="true"></i>
            <span style="font-size: 0.72rem;"><?= $isOwner ? 'Menu' : 'Akun' ?></span>
        </button>
    </nav>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <!-- Core App JS -->
    <?php $jsVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/js/app.js') ?: '1'; ?>
    <script src="/assets/js/app.js?v=<?= $jsVer ?>"></script>

    <?php if (isset($extraScripts)): ?>
        <?= $extraScripts ?>
    <?php endif; ?>
</body>
</html>
