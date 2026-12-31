<?php
// app/Controllers/ProductController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Validators\Validator;

class ProductController extends Controller
{
    public function index(Request $request): void
    {
        $productModel = new Product();
        $products = $productModel->allWithCategory(false);

        $this->render('products.index', [
            'title' => 'Daftar Produk & Menu',
            'products' => $products,
        ]);
    }

    public function create(Request $request): void
    {
        $catModel = new Category();
        $categories = $catModel->allActive();

        $this->render('products.create', [
            'title' => 'Tambah Menu / Produk Baru',
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'sku' => 'required|min:2|max:50|unique:products,sku',
            'name' => 'required|min:2|max:150',
            'category_id' => 'required|numeric',
            'product_type' => 'required|in:recipe,packaged',
            'base_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/products/create');
            return;
        }

        // Image upload handling
        $uploadResult = $this->handleImageUpload($request->file('image'), null);
        if (!$uploadResult['ok']) {
            $this->flash('error', $uploadResult['error']);
            $this->redirect('/products/create');
            return;
        }
        $imagePath = $uploadResult['path'];

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $productType = (string)$request->post('product_type');
            $basePrice = (float)$request->post('base_price');
            $packagedStock = (float)($request->post('packaged_stock') ?? 0);
            $packagedMin = (float)($request->post('packaged_min_stock') ?? 0);
            $packagedCost = (float)($request->post('packaged_unit_cost') ?? 0);

            $prodModel = new Product();
            $productId = $prodModel->insert([
                'category_id' => (int)$request->post('category_id'),
                'sku' => strtoupper(trim((string)$request->post('sku'))),
                'name' => trim((string)$request->post('name')),
                'product_type' => $productType,
                'description' => $request->post('description'),
                'image' => $imagePath,
                'base_price' => $basePrice,
                'packaged_stock' => $productType === 'packaged' ? $packagedStock : 0,
                'packaged_min_stock' => $productType === 'packaged' ? $packagedMin : 0,
                'packaged_unit_cost' => $productType === 'packaged' ? $packagedCost : 0,
                'is_available' => $request->post('is_available') ? 1 : 0,
                'is_active' => 1,
            ]);

            // Save Variants only for recipe products
            if ($productType === 'recipe') {
                $variantNames = $request->post('variant_names') ?? [];
                $variantPrices = $request->post('variant_prices') ?? [];

                $variantModel = new ProductVariant();
                $insertedVariant = false;
                if (!empty($variantNames) && is_array($variantNames)) {
                    foreach ($variantNames as $i => $vName) {
                        $vName = trim((string)$vName);
                        if ($vName !== '') {
                            $vPrice = isset($variantPrices[$i]) && is_numeric($variantPrices[$i]) ? (float)$variantPrices[$i] : $basePrice;
                            $variantModel->insert([
                                'product_id' => $productId,
                                'variant_name' => $vName,
                                'sku_suffix' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $vName), 0, 4)),
                                'price' => $vPrice,
                                'is_active' => 1,
                            ]);
                            $insertedVariant = true;
                        }
                    }
                }
                if (!$insertedVariant) {
                    // Default regular variant
                    $variantModel->insert([
                        'product_id' => $productId,
                        'variant_name' => 'Regular',
                        'sku_suffix' => 'REG',
                        'price' => $basePrice,
                        'is_active' => 1,
                    ]);
                }
            }

            $db->commit();
            $this->auditLog('CREATE', 'products', $productId, null, ['name' => $request->post('name')], "Membuat produk baru {$request->post('name')}");
            $this->flash('success', "Produk '{$request->post('name')}' berhasil ditambahkan.");
            $this->redirect('/products');

        } catch (\Exception $e) {
            $db->rollBack();
            $this->flash('error', "Gagal menyimpan produk: " . $e->getMessage());
            $this->redirect('/products/create');
        }
    }

    public function edit(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $productModel = new Product();
        $product = $productModel->findWithDetails($id);

        if (!$product) {
            $this->flash('error', 'Produk tidak ditemukan.');
            $this->redirect('/products');
            return;
        }

        $catModel = new Category();
        $categories = $catModel->allActive();

        $this->render('products.edit', [
            'title' => 'Edit Produk: ' . $product['name'],
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $productModel = new Product();
        $product = $productModel->findWithDetails($id);

        if (!$product) {
            $this->flash('error', 'Produk tidak ditemukan.');
            $this->redirect('/products');
            return;
        }

        $validator = Validator::make($request->all(), [
            'sku' => "required|min:2|max:50|unique:products,sku,{$id}",
            'name' => 'required|min:2|max:150',
            'category_id' => 'required|numeric',
            'base_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect("/products/edit/{$id}");
            return;
        }

        // Image upload handling
        $uploadResult = $this->handleImageUpload($request->file('image'), $product['image']);
        if (!$uploadResult['ok']) {
            $this->flash('error', $uploadResult['error']);
            $this->redirect("/products/edit/{$id}");
            return;
        }
        $imagePath = $uploadResult['path'];

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $basePrice = (float)$request->post('base_price');
            $packagedStock = (float)($request->post('packaged_stock') ?? $product['packaged_stock']);
            $packagedMin = (float)($request->post('packaged_min_stock') ?? $product['packaged_min_stock']);
            $packagedCost = (float)($request->post('packaged_unit_cost') ?? $product['packaged_unit_cost']);

            $productModel->update($id, [
                'category_id' => (int)$request->post('category_id'),
                'sku' => strtoupper(trim((string)$request->post('sku'))),
                'name' => trim((string)$request->post('name')),
                'description' => $request->post('description'),
                'image' => $imagePath,
                'base_price' => $basePrice,
                'packaged_stock' => $product['product_type'] === 'packaged' ? $packagedStock : 0,
                'packaged_min_stock' => $product['product_type'] === 'packaged' ? $packagedMin : 0,
                'packaged_unit_cost' => $product['product_type'] === 'packaged' ? $packagedCost : 0,
                'is_available' => $request->post('is_available') ? 1 : 0,
                'is_active' => $request->post('is_active') ? 1 : 0,
            ]);

            // Update or add variants
            $existVarIds = $request->post('exist_variant_ids') ?? [];
            $existVarNames = $request->post('exist_variant_names') ?? [];
            $existVarPrices = $request->post('exist_variant_prices') ?? [];
            $variantModel = new ProductVariant();

            if (!empty($existVarIds)) {
                foreach ($existVarIds as $idx => $vId) {
                    $vId = (int)$vId;
                    if (isset($existVarNames[$idx])) {
                        $variantModel->update($vId, [
                            'variant_name' => trim((string)$existVarNames[$idx]),
                            'price' => (float)$existVarPrices[$idx],
                        ]);
                    }
                }
            }

            // New variants added
            $newNames = $request->post('new_variant_names') ?? [];
            $newPrices = $request->post('new_variant_prices') ?? [];
            if (!empty($newNames)) {
                foreach ($newNames as $nIdx => $nName) {
                    $nName = trim((string)$nName);
                    if ($nName !== '') {
                        $nPrice = (float)($newPrices[$nIdx] ?? $basePrice);
                        $variantModel->insert([
                            'product_id' => $id,
                            'variant_name' => $nName,
                            'sku_suffix' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $nName), 0, 4)),
                            'price' => $nPrice,
                            'is_active' => 1,
                        ]);
                    }
                }
            }

            $db->commit();
            $this->auditLog('UPDATE', 'products', $id, $product, ['name' => $request->post('name')], "Memperbarui produk {$request->post('name')}");
            $this->flash('success', "Produk '{$request->post('name')}' berhasil diperbarui.");
            $this->redirect('/products');

        } catch (\Exception $e) {
            $db->rollBack();
            $this->flash('error', "Gagal memperbarui produk: " . $e->getMessage());
            $this->redirect("/products/edit/{$id}");
        }
    }

    public function toggleAvailability(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $productModel = new Product();
        $product = $productModel->find($id);

        if ($product) {
            $newStatus = (int)$product['is_available'] === 1 ? 0 : 1;
            $productModel->update($id, ['is_available' => $newStatus]);
            $this->flash('success', "Status ketersediaan '{$product['name']}' berhasil diubah.");
        }

        $this->redirect('/products');
    }

    /**
     * Validate and store an uploaded product image if present.
     *
     * @return array{ok: bool, path: ?string, error: ?string}
     */
    public function handleImageUpload(?array $file, ?string $defaultPath): array
    {
        if (!$file) {
            return ['ok' => true, 'path' => $defaultPath, 'error' => null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'path' => $defaultPath, 'error' => 'Gagal mengunggah gambar produk.'];
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedMimes, true)) {
            return ['ok' => false, 'path' => $defaultPath, 'error' => 'Format gambar harus JPEG, PNG, atau WEBP.'];
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return ['ok' => false, 'path' => $defaultPath, 'error' => 'Ukuran foto maksimal 2MB.'];
        }

        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $ext = $extMap[$mime] ?? strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newFilename = 'prod_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $targetDir = dirname(__DIR__, 2) . '/public/uploads/products';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $newFilename)) {
            return ['ok' => false, 'path' => $defaultPath, 'error' => 'Gagal menyimpan file gambar produk.'];
        }

        return ['ok' => true, 'path' => '/uploads/products/' . $newFilename, 'error' => null];
    }
}
