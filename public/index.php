<?php
// public/index.php - Front Controller

declare(strict_types=1);

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__) . '/storage/logs/app.log');

// Set Timezone to Asia/Jakarta (WIB)
date_default_timezone_set('Asia/Jakarta');

// PSR-4 Autoloader for App\ namespace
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
        require $file;
    }
});

// Load Environment Configuration
\App\Core\Env::load(dirname(__DIR__) . '/.env');

// Start Session
\App\Core\Session::start();

// Initialize Router and Request
$request = new \App\Core\Request();
$router = new \App\Core\Router();

// Middlewares
$auth = \App\Middleware\AuthMiddleware::class;
$owner = \App\Middleware\OwnerMiddleware::class;
$csrf = \App\Middleware\CsrfMiddleware::class;

// Define Routes
// Home & Auth
$router->get('/', function ($req) {
    \App\Core\Response::redirect('/dashboard');
});
$router->get('/login', [\App\Controllers\AuthController::class, 'showLogin']);
$router->post('/login', [\App\Controllers\AuthController::class, 'login'], [$csrf]);
$router->post('/logout', [\App\Controllers\AuthController::class, 'logout'], [$csrf]);

// Dashboard
$router->get('/dashboard', [\App\Controllers\DashboardController::class, 'index'], [$auth]);

// POS / Kasir
$router->get('/pos', [\App\Controllers\PosController::class, 'index'], [$auth]);
$router->post('/pos/checkout', [\App\Controllers\PosController::class, 'checkout'], [$auth, $csrf]);
$router->get('/receipt/{id}', [\App\Controllers\PosController::class, 'receipt'], [$auth]);
$router->post('/pos/void/{id}', [\App\Controllers\PosController::class, 'voidTransaction'], [$owner, $csrf]);

// Shifts
$router->get('/shifts', [\App\Controllers\ShiftController::class, 'index'], [$auth]);
$router->get('/shifts/open', [\App\Controllers\ShiftController::class, 'showOpen'], [$auth]);
$router->post('/shifts/open', [\App\Controllers\ShiftController::class, 'open'], [$auth, $csrf]);
$router->get('/shifts/close', [\App\Controllers\ShiftController::class, 'showClose'], [$auth]);
$router->post('/shifts/close', [\App\Controllers\ShiftController::class, 'close'], [$auth, $csrf]);

// Expenses
$router->get('/expenses', [\App\Controllers\ExpenseController::class, 'index'], [$auth]);
$router->post('/expenses', [\App\Controllers\ExpenseController::class, 'store'], [$auth, $csrf]);

// Master Data: Categories (Owner)
$router->get('/categories', [\App\Controllers\CategoryController::class, 'index'], [$owner]);
$router->post('/categories', [\App\Controllers\CategoryController::class, 'store'], [$owner, $csrf]);
$router->post('/categories/update/{id}', [\App\Controllers\CategoryController::class, 'update'], [$owner, $csrf]);
$router->post('/categories/delete/{id}', [\App\Controllers\CategoryController::class, 'delete'], [$owner, $csrf]);

// Master Data: Products (Owner)
$router->get('/products', [\App\Controllers\ProductController::class, 'index'], [$owner]);
$router->get('/products/create', [\App\Controllers\ProductController::class, 'create'], [$owner]);
$router->post('/products', [\App\Controllers\ProductController::class, 'store'], [$owner, $csrf]);
$router->get('/products/edit/{id}', [\App\Controllers\ProductController::class, 'edit'], [$owner]);
$router->post('/products/update/{id}', [\App\Controllers\ProductController::class, 'update'], [$owner, $csrf]);
$router->post('/products/toggle-availability/{id}', [\App\Controllers\ProductController::class, 'toggleAvailability'], [$owner, $csrf]);

// Master Data: Ingredients (Owner)
$router->get('/ingredients', [\App\Controllers\IngredientController::class, 'index'], [$owner]);
$router->post('/ingredients', [\App\Controllers\IngredientController::class, 'store'], [$owner, $csrf]);
$router->post('/ingredients/update/{id}', [\App\Controllers\IngredientController::class, 'update'], [$owner, $csrf]);

// Master Data: Recipes (Owner)
$router->get('/recipes', [\App\Controllers\RecipeController::class, 'index'], [$owner]);
$router->get('/recipes/edit/{id}', [\App\Controllers\RecipeController::class, 'edit'], [$owner]);
$router->post('/recipes/update/{id}', [\App\Controllers\RecipeController::class, 'update'], [$owner, $csrf]);

// Master Data: Suppliers (Owner)
$router->get('/suppliers', [\App\Controllers\SupplierController::class, 'index'], [$owner]);
$router->post('/suppliers', [\App\Controllers\SupplierController::class, 'store'], [$owner, $csrf]);
$router->post('/suppliers/update/{id}', [\App\Controllers\SupplierController::class, 'update'], [$owner, $csrf]);

// Purchasing (Owner)
$router->get('/purchases', [\App\Controllers\PurchaseController::class, 'index'], [$owner]);
$router->get('/purchases/create', [\App\Controllers\PurchaseController::class, 'create'], [$owner]);
$router->post('/purchases', [\App\Controllers\PurchaseController::class, 'store'], [$owner, $csrf]);
$router->get('/purchases/show/{id}', [\App\Controllers\PurchaseController::class, 'show'], [$owner]);
$router->post('/purchases/receive/{id}', [\App\Controllers\PurchaseController::class, 'receive'], [$owner, $csrf]);

// Inventory & Opname (Owner)
$router->get('/inventory', [\App\Controllers\InventoryController::class, 'index'], [$owner]);
$router->post('/inventory/adjust', [\App\Controllers\InventoryController::class, 'adjust'], [$owner, $csrf]);

// Reports (Owner)
$router->get('/reports/sales', [\App\Controllers\ReportsController::class, 'sales'], [$owner]);
$router->get('/reports/sales/export-csv', [\App\Controllers\ReportsController::class, 'exportSalesCsv'], [$owner]);
$router->get('/reports/inventory', [\App\Controllers\ReportsController::class, 'inventory'], [$owner]);
$router->get('/reports/inventory/export-csv', [\App\Controllers\ReportsController::class, 'exportInventoryCsv'], [$owner]);
$router->get('/reports/finance', [\App\Controllers\ReportsController::class, 'finance'], [$owner]);
$router->get('/reports/finance/export-csv', [\App\Controllers\ReportsController::class, 'exportFinanceCsv'], [$owner]);

// Users, Settings, Audit (Owner)
$router->get('/users', [\App\Controllers\UserController::class, 'index'], [$owner]);
$router->post('/users', [\App\Controllers\UserController::class, 'store'], [$owner, $csrf]);
$router->post('/users/toggle/{id}', [\App\Controllers\UserController::class, 'toggleActive'], [$owner, $csrf]);

$router->get('/settings', [\App\Controllers\SettingController::class, 'index'], [$owner]);
$router->post('/settings/update', [\App\Controllers\SettingController::class, 'update'], [$owner, $csrf]);

$router->get('/audit-logs', [\App\Controllers\AuditLogController::class, 'index'], [$owner]);

// Dispatch incoming request
$router->dispatch($request);
