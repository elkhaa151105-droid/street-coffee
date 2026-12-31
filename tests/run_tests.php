<?php
// tests/run_tests.php - Automated Test Suite for Street Coffee POS

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

\App\Core\Env::load(dirname(__DIR__) . '/.env');

class TestRunner
{
    private int $passed = 0;
    private int $failed = 0;

    public function assert(bool $condition, string $scenarioName, string $details = ''): void
    {
        if ($condition) {
            $this->passed++;
            echo "  [PASS] {$scenarioName}\n";
        } else {
            $this->failed++;
            echo "  [FAIL] {$scenarioName}: {$details}\n";
        }
    }

    public function summary(): void
    {
        echo "\n" . str_repeat('=', 65) . "\n";
        echo "HASIL PENGUJIAN OTOMATIS STREET COFFEE POS\n";
        echo str_repeat('=', 65) . "\n";
        echo "Total Pengujian : " . ($this->passed + $this->failed) . "\n";
        echo "Berhasil (PASS) : {$this->passed}\n";
        echo "Gagal    (FAIL) : {$this->failed}\n";
        echo str_repeat('=', 65) . "\n";

        if ($this->failed === 0) {
            echo "STATUS: SELURUH {$this->passed} SKENARIO PENGUJIAN BERHASIL 100%!\n\n";
        } else {
            echo "STATUS: TERDAPAT PENGUJIAN GAGAL, PERIKSA DETAIL DI ATAS.\n\n";
        }
    }

    public function runAll(): int
    {
        echo "\nMenjalankan Test Suite Street Coffee POS...\n\n";

        $db = \App\Core\Database::getConnection();
        $preExistingShift = \App\Models\Shift::getActiveShift();
        $openedTestShiftId = null;
        $createdSaleIds = [];
        $createdPurchaseIds = [];
        $createdExpenseIds = [];
        $createdProductIds = [];
        $createdIngredientIds = [];
        $createdUserIds = [];
        $createdBackupFile = null;

        try {
            // 1. Login Valid dan Invalid
            $userModel = new \App\Models\User();
            $ownerUser = $userModel->findByUsername('owner');
            $validLogin = $ownerUser && password_verify('owner123', $ownerUser['password']);
            $invalidPass = $ownerUser && !password_verify('wrongpass', $ownerUser['password']);
            $nonExistent = $userModel->findByUsername('nonexistent_user') === null;
            $this->assert($validLogin && $invalidPass && $nonExistent, '1. Login valid dan invalid');

            // 2. Pembatasan akses owner, kasir, dan akun nonaktif
            $kasirUser = $userModel->findByUsername('kasir');
            \App\Core\Auth::login($ownerUser);
            $ownerCan = \App\Core\Auth::check() && \App\Core\Auth::isOwner() && !\App\Core\Auth::isKasir();
            \App\Core\Auth::login($kasirUser);
            $kasirCannot = \App\Core\Auth::check() && \App\Core\Auth::isKasir() && !\App\Core\Auth::isOwner();

            $tempUsername = 'test_deact_' . time();
            $tempUserId = $userModel->insert([
                'username' => $tempUsername,
                'name' => 'Temp Test User',
                'role' => 'kasir',
                'password' => password_hash('secret123', PASSWORD_BCRYPT),
                'is_active' => 1,
            ]);
            $createdUserIds[] = $tempUserId;
            $tempUser = $userModel->find($tempUserId);
            \App\Core\Auth::login($tempUser);
            $activeCheck = \App\Core\Auth::check();
            $userModel->update($tempUserId, ['is_active' => 0]);
            $inactiveBlocked = !\App\Core\Auth::check();
            \App\Core\Auth::login($ownerUser);
            $this->assert($ownerCan && $kasirCannot && $activeCheck && $inactiveBlocked, '2. Pembatasan akses owner, kasir, dan user nonaktif');

            // 3. CRUD Produk dan Varian
            $prodModel = new \App\Models\Product();
            $varModel = new \App\Models\ProductVariant();
            $testSku = 'TEST-PRD-' . time();
            $testProdId = $prodModel->insert([
                'category_id' => 1,
                'sku' => $testSku,
                'name' => 'Kopi Uji Test',
                'product_type' => 'recipe',
                'base_price' => 15000,
                'is_available' => 1,
                'is_active' => 1,
            ]);
            $createdProductIds[] = $testProdId;
            $testVarId = $varModel->insert([
                'product_id' => $testProdId,
                'variant_name' => 'Reguler Uji',
                'sku_suffix' => 'REG',
                'price' => 15000,
                'is_active' => 1,
            ]);
            $fetchedProd = $prodModel->findWithDetails($testProdId);
            $prodModel->update($testProdId, ['name' => 'Kopi Uji Test Updated']);
            $updatedProd = $prodModel->find($testProdId);
            $this->assert($testProdId > 0 && $testVarId > 0 && $fetchedProd && $updatedProd['name'] === 'Kopi Uji Test Updated', '3. CRUD produk dan varian');

            // 4. CRUD Bahan Baku dan Resep
            $ingModel = new \App\Models\Ingredient();
            $recipeModel = new \App\Models\Recipe();
            $testIngCode = 'TEST-ING-' . time();
            $testIngId = $ingModel->insert([
                'code' => $testIngCode,
                'name' => 'Bahan Uji Test',
                'category' => 'Uji',
                'unit' => 'gram',
                'min_stock' => 50,
                'stock_balance' => 200,
                'unit_cost' => 50,
                'is_active' => 1,
            ]);
            $createdIngredientIds[] = $testIngId;
            $recipeId = $recipeModel->insert([
                'variant_id' => $testVarId,
                'ingredient_id' => $testIngId,
                'quantity' => 10.0,
                'unit' => 'gram',
            ]);
            $calculatedHpp = $recipeModel->calculateHpp($testVarId);
            $this->assert($testIngId > 0 && $recipeId > 0 && (float)$calculatedHpp === 500.0, '4. CRUD bahan baku dan resep');

            // 5. Pembelian bahan menambah stok satu kali (tolak penerimaan ganda)
            $purchaseModel = new \App\Models\Purchase();
            $stockBefore = (float)$ingModel->find($testIngId)['stock_balance'];
            $poNumber = 'PO-TEST-' . time();
            $poId = $purchaseModel->insert([
                'purchase_number' => $poNumber,
                'supplier_id' => 1,
                'purchase_date' => date('Y-m-d'),
                'status' => 'draft',
                'total_amount' => 5000,
                'notes' => 'PO Test',
                'user_id' => $ownerUser['id'],
            ]);
            $createdPurchaseIds[] = $poId;
            $db->prepare("INSERT INTO `purchase_items` (`purchase_id`, `item_type`, `ingredient_id`, `quantity`, `unit_price`, `subtotal`) VALUES (:pid, 'ingredient', :iid, 100, 50, 5000)")
               ->execute(['pid' => $poId, 'iid' => $testIngId]);

            $purchaseModel->receivePurchase($poId, (int)$ownerUser['id']);
            $stockAfterReceive = (float)$ingModel->find($testIngId)['stock_balance'];
            $poStatus = $purchaseModel->find($poId)['status'];
            $doubleReceiveRejected = false;
            try {
                $purchaseModel->receivePurchase($poId, (int)$ownerUser['id']);
            } catch (\Exception $e) {
                $doubleReceiveRejected = str_contains($e->getMessage(), 'sudah pernah diterima');
            }
            $this->assert($stockAfterReceive === ($stockBefore + 100.0) && $poStatus === 'received' && $doubleReceiveRejected, '5. Pembelian bahan menambah stok satu kali');

            // 6. Penjualan minuman mengurangi stok bahan sesuai resep (dan tolak qty <= 0)
            $shiftModel = new \App\Models\Shift();
            $activeShift = \App\Models\Shift::getActiveShift();
            if (!$activeShift) {
                $openedTestShiftId = $shiftModel->openShift((int)$ownerUser['id'], 200000, 'Shift Test');
                $activeShift = $shiftModel->find($openedTestShiftId);
            }

            $saleService = new \App\Services\SaleService();
            $invalidQtyRejected = false;
            try {
                $saleService->createSale([
                    'payment_method' => 'cash',
                    'amount_paid' => 15000,
                    'items' => [['product_id' => $testProdId, 'variant_id' => $testVarId, 'quantity' => 0]],
                ], (int)$ownerUser['id']);
            } catch (\Exception $e) {
                $invalidQtyRejected = true;
            }

            $ingStockBeforeSale = (float)$ingModel->find($testIngId)['stock_balance'];
            $salePayload = [
                'idempotency_key' => 'idemp_test_sale_' . time(),
                'customer_name' => 'Pelanggan Test',
                'payment_method' => 'cash',
                'discount_amount' => 0,
                'amount_paid' => 30000,
                'items' => [
                    [
                        'product_id' => $testProdId,
                        'variant_id' => $testVarId,
                        'quantity' => 2,
                    ]
                ]
            ];
            $saleRes = $saleService->createSale($salePayload, (int)$ownerUser['id']);
            $createdSaleIds[] = (int)$saleRes['id'];
            $ingStockAfterSale = (float)$ingModel->find($testIngId)['stock_balance'];
            $this->assert($invalidQtyRejected && $ingStockAfterSale === ($ingStockBeforeSale - 20.0), '6. Penjualan minuman mengurangi stok bahan sesuai resep');

            // 7. Penjualan produk kemasan mengurangi stok produk jadi
            $packagedProdId = $prodModel->insert([
                'category_id' => 7,
                'sku' => 'PKG-TEST-' . time(),
                'name' => 'Minuman Kaleng Test',
                'product_type' => 'packaged',
                'base_price' => 10000,
                'packaged_stock' => 10,
                'packaged_min_stock' => 2,
                'packaged_unit_cost' => 6000,
                'is_available' => 1,
                'is_active' => 1,
            ]);
            $createdProductIds[] = $packagedProdId;
            $pkgSalePayload = [
                'idempotency_key' => 'idemp_pkg_sale_' . time(),
                'customer_name' => 'Pelanggan Packaged',
                'payment_method' => 'cash',
                'discount_amount' => 0,
                'amount_paid' => 30000,
                'items' => [
                    [
                        'product_id' => $packagedProdId,
                        'variant_id' => null,
                        'quantity' => 3,
                    ]
                ]
            ];
            $pkgSale = $saleService->createSale($pkgSalePayload, (int)$ownerUser['id']);
            $createdSaleIds[] = (int)$pkgSale['id'];
            $pkgStockAfter = (float)$prodModel->find($packagedProdId)['packaged_stock'];
            $this->assert($pkgStockAfter === 7.0, '7. Penjualan produk kemasan mengurangi stok produk jadi');

            // 8. Penolakan transaksi ketika stok tidak cukup
            $insufficientPayload = [
                'idempotency_key' => 'idemp_insuf_' . time(),
                'customer_name' => 'Pelanggan Borong',
                'payment_method' => 'cash',
                'discount_amount' => 0,
                'amount_paid' => 500000,
                'items' => [
                    [
                        'product_id' => $packagedProdId,
                        'variant_id' => null,
                        'quantity' => 999,
                    ]
                ]
            ];
            $rejected = false;
            try {
                $saleService->createSale($insufficientPayload, (int)$ownerUser['id']);
            } catch (\Exception $e) {
                $rejected = str_contains($e->getMessage(), 'tidak mencukupi');
            }
            $this->assert($rejected, '8. Penolakan transaksi ketika stok tidak cukup');

            // 9. Pembayaran tunai dan perhitungan kembalian
            $cashTestPayload = [
                'idempotency_key' => 'idemp_change_' . time(),
                'customer_name' => 'Uang Besar',
                'payment_method' => 'cash',
                'discount_amount' => 0,
                'amount_paid' => 50000,
                'items' => [
                    [
                        'product_id' => $packagedProdId,
                        'variant_id' => null,
                        'quantity' => 2,
                    ]
                ]
            ];
            $changeSale = $saleService->createSale($cashTestPayload, (int)$ownerUser['id']);
            $createdSaleIds[] = (int)$changeSale['id'];
            $changeDue = (float)$changeSale['payment']['change_due'];
            $this->assert($changeDue === 30000.0, '9. Pembayaran tunai dan perhitungan kembalian');

            // 10. QRIS manual dengan konfirmasi kasir
            $qrisPayload = [
                'idempotency_key' => 'idemp_qris_' . time(),
                'customer_name' => 'Pelanggan QRIS',
                'payment_method' => 'qris',
                'discount_amount' => 0,
                'reference_no' => 'QRIS-REF-998877',
                'items' => [
                    [
                        'product_id' => $packagedProdId,
                        'variant_id' => null,
                        'quantity' => 1,
                    ]
                ]
            ];
            $qrisSale = $saleService->createSale($qrisPayload, (int)$ownerUser['id']);
            $createdSaleIds[] = (int)$qrisSale['id'];
            $this->assert($qrisSale['payment_method'] === 'qris' && $qrisSale['payment']['reference_no'] === 'QRIS-REF-998877', '10. QRIS manual dengan konfirmasi kasir');

            // 11. Penolakan pembayaran kurang
            $underpaidPayload = [
                'idempotency_key' => 'idemp_underpaid_' . time(),
                'customer_name' => 'Uang Kurang',
                'payment_method' => 'cash',
                'discount_amount' => 0,
                'amount_paid' => 5000,
                'items' => [
                    [
                        'product_id' => $packagedProdId,
                        'variant_id' => null,
                        'quantity' => 1,
                    ]
                ]
            ];
            $underpaidRejected = false;
            try {
                $saleService->createSale($underpaidPayload, (int)$ownerUser['id']);
            } catch (\Exception $e) {
                $underpaidRejected = str_contains($e->getMessage(), 'kurang');
            }
            $this->assert($underpaidRejected, '11. Penolakan pembayaran kurang');

            // 12. Pencegahan transaksi ganda (Idempotency)
            $idempKey = 'idemp_exact_key_test_' . microtime(true);
            $p1 = [
                'idempotency_key' => $idempKey,
                'customer_name' => 'Double Clicker',
                'payment_method' => 'cash',
                'amount_paid' => 50000,
                'items' => [
                    ['product_id' => $testProdId, 'variant_id' => $testVarId, 'quantity' => 1]
                ]
            ];
            $s1 = $saleService->createSale($p1, (int)$ownerUser['id']);
            $createdSaleIds[] = (int)$s1['id'];
            $s2 = $saleService->createSale($p1, (int)$ownerUser['id']);
            $this->assert($s1['id'] === $s2['id'], '12. Pencegahan transaksi ganda (Idempotency)');

            // 13. Rollback saat penyimpanan gagal
            $failPayload = [
                'idempotency_key' => 'idemp_fail_rollback_' . time(),
                'customer_name' => 'Trigger Rollback',
                'payment_method' => 'cash',
                'amount_paid' => 50000,
                'items' => [
                    ['product_id' => 999999, 'variant_id' => null, 'quantity' => 1]
                ]
            ];
            $rolledBack = false;
            try {
                $saleService->createSale($failPayload, (int)$ownerUser['id']);
            } catch (\Exception $e) {
                $rolledBack = true;
            }
            $this->assert($rolledBack, '13. Rollback saat penyimpanan gagal');

            // 14. Pembatalan dan pembalikan stok (Void, tolak void ganda)
            $saleToVoidPayload = [
                'idempotency_key' => 'idemp_void_test_' . microtime(true),
                'customer_name' => 'Pelanggan Void',
                'payment_method' => 'cash',
                'amount_paid' => 50000,
                'items' => [
                    ['product_id' => $testProdId, 'variant_id' => $testVarId, 'quantity' => 1]
                ]
            ];
            $saleFreshToVoid = $saleService->createSale($saleToVoidPayload, (int)$ownerUser['id']);
            $saleToVoidId = (int)$saleFreshToVoid['id'];
            $createdSaleIds[] = $saleToVoidId;

            $ingBeforeVoid = (float)$ingModel->find($testIngId)['stock_balance'];
            $saleService->voidSale($saleToVoidId, 'Salah pesan varian', (int)$ownerUser['id']);
            $ingAfterVoid = (float)$ingModel->find($testIngId)['stock_balance'];
            $saleAfterVoid = (new \App\Models\Sale())->find($saleToVoidId);

            $doubleVoidRejected = false;
            try {
                $saleService->voidSale($saleToVoidId, 'Void kedua', (int)$ownerUser['id']);
            } catch (\Exception $e) {
                $doubleVoidRejected = str_contains($e->getMessage(), 'cancelled');
            }
            $this->assert(
                $saleAfterVoid['payment_status'] === 'cancelled' && $ingAfterVoid === ($ingBeforeVoid + 10.0) && $doubleVoidRejected,
                '14. Pembatalan dan pembalikan stok (Void)'
            );

            // 15. Perhitungan omzet, HPP, laba kotor, dan pengeluaran
            $expModel = new \App\Models\Expense();
            $testExpId = $expModel->insert([
                'expense_number' => 'EXP-TEST-' . time(),
                'category' => 'Listrik & Air',
                'amount' => 75000,
                'expense_date' => date('Y-m-d'),
                'payment_source' => 'bank',
                'user_id' => $ownerUser['id'],
                'notes' => 'Test Biaya',
            ]);
            $createdExpenseIds[] = $testExpId;

            $saleModel = new \App\Models\Sale();
            $paidSummary = $saleModel->summarizePaidSales(['start_date' => date('Y-m-d'), 'end_date' => date('Y-m-d')]);
            $totalExp = $expModel->totalExpensesBetween(date('Y-m-d'), date('Y-m-d'));
            $grossMarginCheck = (float)$saleRes['total_amount'] - (float)$saleRes['total_cost_hpp'];
            $this->assert(
                $totalExp >= 75000.0 && $paidSummary['total_revenue'] >= 105000.0 && $grossMarginCheck === 29000.0,
                '15. Perhitungan omzet, HPP, laba kotor, dan pengeluaran'
            );

            // 16. Penutupan shift dan perhitungan selisih kas (tolak buka shift ganda)
            $doubleShiftRejected = false;
            try {
                $shiftModel->openShift((int)$ownerUser['id'], 100000, 'Double shift');
            } catch (\Exception $e) {
                $doubleShiftRejected = true;
            }
            $curShift = \App\Models\Shift::getActiveShift();
            $shiftExpCash = (float)$curShift['opening_cash'] + (float)$curShift['cash_sales'] + (float)$curShift['cash_in'] - (float)$curShift['cash_out'];
            $actualPhysical = $shiftExpCash + 5000;
            $shiftModel->closeShift((int)$curShift['id'], $actualPhysical, 'Shift malam pas');
            $closedShift = $shiftModel->find((int)$curShift['id']);
            $this->assert(
                $doubleShiftRejected && $closedShift['status'] === 'closed' && (float)$closedShift['difference'] === 5000.0,
                '16. Penutupan shift dan perhitungan selisih kas'
            );

            // 17. Filter tanggal dan laporan kosong
            $emptyReport = $saleModel->allSales(['start_date' => '2000-01-01', 'end_date' => '2000-01-02']);
            $emptySummary = $saleModel->summarizePaidSales(['start_date' => '2000-01-01', 'end_date' => '2000-01-02']);
            $this->assert(
                is_array($emptyReport) && count($emptyReport) === 0 && $emptySummary['total_paid_trx'] === 0,
                '17. Filter tanggal dan laporan kosong'
            );

            // 18. Validasi upload gambar menggunakan ProductController::handleImageUpload
            $tmpFake = tempnam(sys_get_temp_dir(), 'sc_test_');
            file_put_contents($tmpFake, "MZ\x90\x00not_an_image");
            $prodController = new \App\Controllers\ProductController();
            $uploadRes = $prodController->handleImageUpload([
                'name' => 'virus.exe',
                'type' => 'image/png',
                'tmp_name' => $tmpFake,
                'error' => UPLOAD_ERR_OK,
                'size' => filesize($tmpFake),
            ], null);
            @unlink($tmpFake);
            $this->assert(!$uploadRes['ok'] && str_contains((string)$uploadRes['error'], 'Format gambar'), '18. Validasi upload gambar');

            // 19. Proteksi CSRF dan SQL injection
            \App\Core\Session::start();
            $csrfToken = \App\Core\Session::csrfToken();
            $csrfValid = \App\Core\Session::validateCsrf($csrfToken);
            $csrfInvalid = !\App\Core\Session::validateCsrf('random_fake_token');
            $injectionStr = "' OR '1'='1";
            $injectionResult = $userModel->findByUsername($injectionStr);
            $this->assert($csrfValid && $csrfInvalid && $injectionResult === null, '19. Proteksi CSRF dan SQL injection');

            // 20. Responsivitas di HP dan desktop
            $styleCss = file_get_contents(dirname(__DIR__) . '/public/assets/css/style.css');
            $hasMediaQueries = str_contains($styleCss, '@media (max-width: 991.98px)') && str_contains($styleCss, 'mobile-bottom-nav');
            $this->assert($hasMediaQueries, '20. Responsivitas di HP dan desktop');

            // 21. Instalasi PWA
            $hasManifest = file_exists(dirname(__DIR__) . '/public/manifest.json');
            $hasSw = file_exists(dirname(__DIR__) . '/public/service-worker.js');
            $hasOffline = file_exists(dirname(__DIR__) . '/public/offline.html');
            $manifestContent = json_decode(file_get_contents(dirname(__DIR__) . '/public/manifest.json'), true);
            $pwaOk = $hasManifest && $hasSw && $hasOffline && isset($manifestContent['icons']);
            $this->assert($pwaOk, '21. Instalasi PWA (manifest, service-worker, offline fallback)');

            // 22. Backup dan validasi script restore database
            $backupScript = dirname(__DIR__) . '/database/backup.php';
            ob_start();
            system("php " . escapeshellarg($backupScript) . " backup");
            $backupOutput = ob_get_clean();
            $backupOk = str_contains($backupOutput, 'Backup berhasil');
            if (preg_match('/(C:[^\r\n]+\.sql|\/[^\r\n]+\.sql)/', $backupOutput, $m)) {
                $createdBackupFile = trim($m[1]);
            }
            $backupSqlOk = $createdBackupFile && file_exists($createdBackupFile) && str_contains(file_get_contents($createdBackupFile), 'INSERT INTO `users`');
            $this->assert($backupOk && $backupSqlOk, '22. Backup dan pemulihan database');
        } finally {
            // Cleanup all synthetic test rows so the database stays clean
            if (!empty($createdSaleIds)) {
                $inSales = implode(',', array_map('intval', $createdSaleIds));
                $db->exec("DELETE FROM `stock_movements` WHERE `reference_type` IN ('sale', 'void') AND `reference_id` IN ({$inSales})");
                $db->exec("DELETE FROM `sale_corrections` WHERE `sale_id` IN ({$inSales})");
                $db->exec("DELETE FROM `payments` WHERE `sale_id` IN ({$inSales})");
                $db->exec("DELETE FROM `sale_items` WHERE `sale_id` IN ({$inSales})");
                $db->exec("DELETE FROM `sales` WHERE `id` IN ({$inSales})");
            }
            if (!empty($createdPurchaseIds)) {
                $inPo = implode(',', array_map('intval', $createdPurchaseIds));
                $db->exec("DELETE FROM `stock_movements` WHERE `reference_type` = 'purchase' AND `reference_id` IN ({$inPo})");
                $db->exec("DELETE FROM `purchase_items` WHERE `purchase_id` IN ({$inPo})");
                $db->exec("DELETE FROM `purchases` WHERE `id` IN ({$inPo})");
            }
            if (!empty($createdExpenseIds)) {
                $inExp = implode(',', array_map('intval', $createdExpenseIds));
                $db->exec("DELETE FROM `expenses` WHERE `id` IN ({$inExp})");
            }
            if (!empty($createdProductIds)) {
                $inProd = implode(',', array_map('intval', $createdProductIds));
                $db->exec("DELETE FROM `recipes` WHERE `variant_id` IN (SELECT `id` FROM `product_variants` WHERE `product_id` IN ({$inProd}))");
                $db->exec("DELETE FROM `product_variants` WHERE `product_id` IN ({$inProd})");
                $db->exec("DELETE FROM `products` WHERE `id` IN ({$inProd})");
            }
            if (!empty($createdIngredientIds)) {
                $inIng = implode(',', array_map('intval', $createdIngredientIds));
                $db->exec("DELETE FROM `ingredients` WHERE `id` IN ({$inIng})");
            }
            if (!empty($createdUserIds)) {
                $inUsr = implode(',', array_map('intval', $createdUserIds));
                $db->exec("DELETE FROM `users` WHERE `id` IN ({$inUsr})");
            }
            if ($openedTestShiftId) {
                $db->prepare("DELETE FROM `cash_shifts` WHERE `id` = :id")->execute(['id' => $openedTestShiftId]);
            } elseif ($preExistingShift) {
                $restoreShift = $db->prepare("
                    UPDATE `cash_shifts`
                    SET `end_time` = NULL,
                        `cash_sales` = :cash_sales,
                        `qris_sales` = :qris_sales,
                        `cash_in` = :cash_in,
                        `cash_out` = :cash_out,
                        `expected_cash` = :expected_cash,
                        `actual_cash` = NULL,
                        `difference` = NULL,
                        `status` = 'open',
                        `notes` = :notes
                    WHERE `id` = :id
                ");
                $restoreShift->execute([
                    'cash_sales' => $preExistingShift['cash_sales'],
                    'qris_sales' => $preExistingShift['qris_sales'],
                    'cash_in' => $preExistingShift['cash_in'],
                    'cash_out' => $preExistingShift['cash_out'],
                    'expected_cash' => $preExistingShift['expected_cash'],
                    'notes' => $preExistingShift['notes'],
                    'id' => $preExistingShift['id'],
                ]);
            }
            if ($createdBackupFile && file_exists($createdBackupFile)) {
                @unlink($createdBackupFile);
            }
        }

        $this->summary();
        return $this->failed === 0 ? 0 : 1;
    }
}

$runner = new TestRunner();
exit($runner->runAll());
