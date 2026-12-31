<?php
// app/Controllers/CategoryController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Category;
use App\Validators\Validator;

class CategoryController extends Controller
{
    public function index(Request $request): void
    {
        $categoryModel = new Category();
        $categories = $categoryModel->allCategories();

        $this->render('categories.index', [
            'title' => 'Kategori Menu',
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/categories');
            return;
        }

        $name = trim((string)$request->post('name'));
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        $description = $request->post('description');
        $isActive = $request->post('is_active') ? 1 : 0;

        $categoryModel = new Category();
        $id = $categoryModel->insert([
            'name' => $name,
            'slug' => $slug . '-' . time(),
            'description' => $description,
            'is_active' => $isActive,
        ]);

        $this->auditLog('CREATE', 'categories', $id, null, ['name' => $name], "Membuat kategori {$name}");
        $this->flash('success', "Kategori '{$name}' berhasil ditambahkan.");
        $this->redirect('/categories');
    }

    public function update(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $categoryModel = new Category();
        $category = $categoryModel->find($id);

        if (!$category) {
            $this->flash('error', 'Kategori tidak ditemukan.');
            $this->redirect('/categories');
            return;
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/categories');
            return;
        }

        $name = trim((string)$request->post('name'));
        $description = $request->post('description');
        $isActive = $request->post('is_active') ? 1 : 0;

        $categoryModel->update($id, [
            'name' => $name,
            'description' => $description,
            'is_active' => $isActive,
        ]);

        $this->auditLog('UPDATE', 'categories', $id, $category, ['name' => $name], "Memperbarui kategori {$name}");
        $this->flash('success', "Kategori '{$name}' berhasil diperbarui.");
        $this->redirect('/categories');
    }

    public function delete(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $categoryModel = new Category();
        $category = $categoryModel->find($id);

        if (!$category) {
            $this->flash('error', 'Kategori tidak ditemukan.');
            $this->redirect('/categories');
            return;
        }

        if ($categoryModel->hasProducts($id)) {
            $this->flash('error', "Kategori '{$category['name']}' tidak dapat dihapus karena masih digunakan oleh produk. Anda dapat menonaktifkannya.");
            $this->redirect('/categories');
            return;
        }

        $categoryModel->delete($id);
        $this->auditLog('DELETE', 'categories', $id, $category, null, "Menghapus kategori {$category['name']}");
        $this->flash('success', "Kategori '{$category['name']}' berhasil dihapus.");
        $this->redirect('/categories');
    }
}
