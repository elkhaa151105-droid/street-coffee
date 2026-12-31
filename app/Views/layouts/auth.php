<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#FCFBFA">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Warkop Suganda">
    <title><?= isset($title) ? $e($title) . ' - ' : '' ?>Warkop Suganda POS</title>
    <?php $iconVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/icons/icon-192.png') ?: '1'; ?>
    <?php $logoVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/img/logo-suganda.png') ?: '1'; ?>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="/assets/icons/icon-192.png?v=<?= $iconVer ?>">
    <link rel="apple-touch-icon" href="/assets/icons/icon-192.png?v=<?= $iconVer ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php $cssVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/css/style.css') ?: '1'; ?>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= $cssVer ?>">
    <style>
        body.auth-page {
            background-color: var(--cd-surface);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1.25rem;
        }
        .auth-tray {
            width: 100%;
            max-width: 440px;
            background-color: var(--cd-surface-tray);
            border-radius: var(--cd-radius-xl);
            padding: 8px;
        }
        .login-card {
            background-color: var(--cd-surface-card);
            border: 1px solid var(--cd-hairline);
            border-radius: var(--cd-radius-lg);
            overflow: hidden;
        }
        .login-header {
            padding: 2rem 1.75rem 1.25rem;
            text-align: center;
            border-bottom: 1px solid var(--cd-hairline);
        }
    </style>
</head>
<body class="auth-page">
    <div id="offline-banner" class="w-100 rounded-3 mb-3" style="max-width: 440px;" role="status" aria-live="polite">
        <i class="bi bi-wifi-off me-1" aria-hidden="true"></i> Anda sedang offline.
    </div>

    <main class="auth-tray">
        <div class="login-card">
            <div class="login-header">
                <img src="/assets/img/logo-suganda.png?v=<?= $logoVer ?>" alt="Warung Kopi Suganda" width="220" height="45" class="login-logo-img">
                <h1 class="h5 fw-semibold mb-1 text-dark">POS &amp; Operasional Kedai</h1>
                <p class="small text-muted mb-0">Masuk untuk mengelola kasir, stok, dan laporan harian.</p>
                <button type="button" class="btn btn-sm pwa-install-btn px-3 mt-3 d-none js-pwa-install-btn">
                    <i class="bi bi-download me-1" aria-hidden="true"></i> Install Aplikasi (PWA)
                </button>
            </div>

            <div class="p-4">
                <?php if (!empty($flashes)): ?>
                    <?php foreach ($flashes as $type => $messages): ?>
                        <?php
                        $alertClass = match($type) {
                            'success' => 'alert-success',
                            'error', 'danger' => 'alert-danger',
                            'warning' => 'alert-warning',
                            default => 'alert-info'
                        };
                        ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="alert <?= $alertClass ?> alert-dismissible fade show small rounded-3 border-0" role="alert">
                                <?= $e($msg) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php $jsVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/js/app.js') ?: '1'; ?>
    <script src="/assets/js/app.js?v=<?= $jsVer ?>"></script>
</body>
</html>
