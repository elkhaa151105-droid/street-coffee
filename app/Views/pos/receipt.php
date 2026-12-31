<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk <?= $e($sale['sale_number']) ?> - <?= $e($settings['store_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php $cssVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/css/style.css') ?: '1'; ?>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= $cssVer ?>">
    <style>
        body {
            background-color: #F8F9FA;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .receipt-container {
            background: #FFF;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        @media print {
            body {
                background: transparent;
                padding: 0;
            }
            .receipt-container {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <!-- Top Action Toolbar (Hidden when printing) -->
    <div class="no-print mb-3 d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-sm btn-dark shadow-sm">
            Cetak Struk Sekarang
        </button>
        <button type="button" onclick="window.close()" class="btn btn-sm btn-outline-secondary">
            Tutup Jendela
        </button>
    </div>

    <!-- Thermal Paper Receipt -->
    <div id="thermal-receipt" class="receipt-container <?= $settings['paper_size'] === '80mm' ? 'thermal-paper-80' : 'thermal-paper-58' ?>">
        <!-- Header -->
        <div class="text-center">
            <?php $logoVer = @filemtime(dirname(__DIR__, 3) . '/public/assets/img/logo-suganda.png') ?: '1'; ?>
            <img src="/assets/img/logo-suganda.png?v=<?= $logoVer ?>" alt="<?= $e($settings['store_name']) ?>" width="160" height="32" class="receipt-logo">
            <div style="font-size: 0.95em; font-weight: bold; letter-spacing: 0.5px;"><?= $e(strtoupper($settings['store_name'])) ?></div>
            <div style="font-size: 0.85em;"><?= $e($settings['store_tagline']) ?></div>
            <div style="font-size: 0.8em; margin-top: 2px;"><?= $e($settings['store_address']) ?></div>
            <div style="font-size: 0.8em;">Telp: <?= $e($settings['store_phone']) ?></div>
        </div>

        <div class="receipt-double-divider"></div>

        <!-- Meta info -->
        <div>
            <div>No. Struk : <?= $e($sale['sale_number']) ?></div>
            <div>Waktu     : <?= date('d-m-Y H:i', strtotime($sale['created_at'])) ?></div>
            <div>Kasir     : <?= $e($sale['cashier_name']) ?></div>
            <div>Pelanggan : <?= $e($sale['customer_name']) ?></div>
        </div>

        <div class="receipt-divider"></div>

        <!-- Items Table -->
        <table style="width: 100%; border-collapse: collapse;">
            <tbody>
                <?php foreach ($sale['items'] as $item): ?>
                    <tr>
                        <td colspan="2" style="font-weight: bold;">
                            <?= $e($item['product_name']) ?>
                            <?php if (!empty($item['variant_name'])): ?>
                                <span style="font-weight: normal; font-size: 0.9em;">(<?= $e($item['variant_name']) ?>)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-left: 10px;">
                            <?= (int)$item['quantity'] ?> x <?= number_format($item['unit_price'], 0, ',', '.') ?>
                            <?php if (!empty($item['notes'])): ?>
                                <div style="font-size: 0.85em; font-style: italic;">* <?= $e($item['notes']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right; vertical-align: top;">
                            <?= number_format($item['subtotal'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="receipt-divider"></div>

        <!-- Totals & Payment Summary -->
        <table style="width: 100%;">
            <tr>
                <td>Subtotal</td>
                <td style="text-align: right;"><?= number_format($sale['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php if ((float)$sale['discount_amount'] > 0): ?>
                <tr>
                    <td>Diskon</td>
                    <td style="text-align: right;">-<?= number_format($sale['discount_amount'], 0, ',', '.') ?></td>
                </tr>
            <?php endif; ?>
            <tr style="font-weight: bold; font-size: 1.1em;">
                <td style="padding-top: 4px;">TOTAL</td>
                <td style="text-align: right; padding-top: 4px;">Rp <?= number_format($sale['total_amount'], 0, ',', '.') ?></td>
            </tr>

            <tr>
                <td style="padding-top: 6px;">Metode Bayar</td>
                <td style="text-align: right; text-transform: uppercase; padding-top: 6px;"><?= $e($sale['payment_method']) ?></td>
            </tr>

            <?php if ($sale['payment_method'] === 'cash'): ?>
                <tr>
                    <td>Tunai Diterima</td>
                    <td style="text-align: right;"><?= number_format($sale['payment']['amount_paid'] ?? $sale['total_amount'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td style="text-align: right; font-weight: bold;"><?= number_format($sale['payment']['change_due'] ?? 0, 0, ',', '.') ?></td>
                </tr>
            <?php else: ?>
                <?php if (!empty($sale['payment']['reference_no'])): ?>
                    <tr>
                        <td>Ref QRIS</td>
                        <td style="text-align: right; font-size: 0.85em;"><?= $e($sale['payment']['reference_no']) ?></td>
                    </tr>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($sale['payment_status'] === 'cancelled'): ?>
                <tr>
                    <td colspan="2" style="text-align: center; color: red; font-weight: bold; padding-top: 8px;">
                        *** TRANSAKSI TELAH DIBATALKAN (VOID) ***
                    </td>
                </tr>
            <?php endif; ?>
        </table>

        <div class="receipt-double-divider"></div>

        <!-- Footer Message -->
        <div class="text-center" style="font-size: 0.85em; margin-top: 8px;">
            <?= nl2br($e($settings['receipt_footer'])) ?>
        </div>
    </div>

    <script>
        // Auto trigger print when loaded
        window.addEventListener('load', () => {
            // setTimeout(() => window.print(), 300);
        });
    </script>
</body>
</html>
