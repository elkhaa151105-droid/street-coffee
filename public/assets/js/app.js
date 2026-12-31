// Street Coffee POS - Core Application JavaScript & PWA Controller

document.addEventListener('DOMContentLoaded', () => {
    // 1. Service Worker Registration & Update Flow (PWA)
    let waitingWorker = null;
    const swUpdateBanner = document.getElementById('sw-update-banner');
    const swUpdateBtn = document.getElementById('sw-update-btn');

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/service-worker.js')
                .then((reg) => {
                    if (reg.waiting) {
                        waitingWorker = reg.waiting;
                        if (swUpdateBanner) swUpdateBanner.classList.remove('d-none');
                    }

                    reg.addEventListener('updatefound', () => {
                        const newWorker = reg.installing;
                        if (!newWorker) return;
                        newWorker.addEventListener('statechange', () => {
                            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                waitingWorker = newWorker;
                                if (swUpdateBanner) swUpdateBanner.classList.remove('d-none');
                            }
                        });
                    });
                })
                .catch(err => console.log('ServiceWorker registration failed:', err));
        });

        let refreshing = false;
        navigator.serviceWorker.addEventListener('controllerchange', () => {
            if (!refreshing) {
                refreshing = true;
                window.location.reload();
            }
        });
    }

    if (swUpdateBtn) {
        swUpdateBtn.addEventListener('click', () => {
            if (waitingWorker) {
                waitingWorker.postMessage({ type: 'SKIP_WAITING' });
            } else {
                window.location.reload();
            }
        });
    }

    // 2. PWA Install Prompt (Android / Chrome / Edge / Desktop + iOS Guidance)
    let deferredInstallPrompt = null;
    const installBtns = document.querySelectorAll('.js-pwa-install-btn');
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent);

    if (isIos && !isStandalone) {
        installBtns.forEach(btn => btn.classList.remove('d-none'));
    }

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredInstallPrompt = e;
        if (!isStandalone) {
            installBtns.forEach(btn => btn.classList.remove('d-none'));
        }
    });

    installBtns.forEach(btn => {
        btn.addEventListener('click', async () => {
            if (deferredInstallPrompt) {
                deferredInstallPrompt.prompt();
                const { outcome } = await deferredInstallPrompt.userChoice;
                if (outcome === 'accepted') {
                    installBtns.forEach(b => b.classList.add('d-none'));
                }
                deferredInstallPrompt = null;
            } else if (isIos) {
                alert('Untuk menginstal aplikasi di iPhone/iPad: ketuk tombol Bagikan (Share) di Safari lalu pilih "Tambah ke Layar Utama" (Add to Home Screen).');
            }
        });
    });

    window.addEventListener('appinstalled', () => {
        deferredInstallPrompt = null;
        installBtns.forEach(btn => btn.classList.add('d-none'));
    });

    // 3. Online / Offline Status Detection
    const offlineBanner = document.getElementById('offline-banner');
    function updateOnlineStatus() {
        if (!offlineBanner) return;
        offlineBanner.style.display = navigator.onLine ? 'none' : 'block';
    }
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    // 4. Responsive Sidebar Drawer Toggle & Backdrop (keyboard focus & aria-expanded)
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const sidebarClose = document.getElementById('sidebar-close');
    const bottomMenuBtn = document.getElementById('mobile-menu-trigger');
    let lastDrawerTrigger = null;

    function syncDrawerExpanded(isOpen) {
        if (bottomMenuBtn) {
            bottomMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }

    function openSidebar(triggerEl = null) {
        if (!sidebar) return;
        lastDrawerTrigger = triggerEl || document.activeElement;
        sidebar.classList.add('show');
        if (backdrop) backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
        syncDrawerExpanded(true);
        if (sidebarClose) {
            sidebarClose.focus();
        }
    }

    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('show');
        if (backdrop) backdrop.classList.remove('show');
        document.body.style.overflow = '';
        syncDrawerExpanded(false);
        if (lastDrawerTrigger && typeof lastDrawerTrigger.focus === 'function') {
            lastDrawerTrigger.focus();
            lastDrawerTrigger = null;
        }
    }

    if (bottomMenuBtn) {
        bottomMenuBtn.addEventListener('click', () => {
            if (sidebar && sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar(bottomMenuBtn);
            }
        });
    }
    if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
            closeSidebar();
        }
    });

    // 5. Auto-label responsive card-table cells from thead headers
    document.querySelectorAll('table.table-mobile-cards').forEach(table => {
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
        if (!headers.length) return;
        table.querySelectorAll('tbody tr').forEach(tr => {
            const cells = tr.querySelectorAll('td');
            if (cells.length === 1 && cells[0].hasAttribute('colspan')) return;
            cells.forEach((td, idx) => {
                if (!td.hasAttribute('data-label') && headers[idx] !== undefined) {
                    td.setAttribute('data-label', headers[idx]);
                }
            });
        });
    });

    // 6. Auto dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            try {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            } catch (e) {}
        }, 5000);
    });
});

// CSRF Token Helper
window.getCsrfToken = function() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
};

// Formatter Helpers
window.formatRupiah = function(number) {
    return 'Rp ' + Number(number).toLocaleString('id-ID');
};
