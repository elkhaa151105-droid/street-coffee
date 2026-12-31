<?php
// app/Controllers/SupplierController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Supplier;
use App\Validators\Validator;

class SupplierController extends Controller
{
    public function index(Request $request): void
    {
        $supplierModel = new Supplier();
        $suppliers = $supplierModel->allActive();

        $this->render('suppliers.index', [
            'title' => 'Daftar Pemasok Bahan Baku',
            'suppliers' => $suppliers,
        ]);
    }

    public function store(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|min:2|max:50|unique:suppliers,code',
            'name' => 'required|min:2|max:150',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/suppliers');
            return;
        }

        $code = strtoupper(trim((string)$request->post('code')));
        $name = trim((string)$request->post('name'));

        $supModel = new Supplier();
        $id = $supModel->insert([
            'code' => $code,
            'name' => $name,
            'contact_person' => $request->post('contact_person'),
            'phone' => $request->post('phone'),
            'email' => $request->post('email'),
            'address' => $request->post('address'),
            'is_active' => 1,
        ]);

        $this->auditLog('CREATE', 'suppliers', $id, null, ['name' => $name], "Menambah pemasok baru {$name}");
        $this->flash('success', "Pemasok '{$name}' berhasil ditambahkan.");
        $this->redirect('/suppliers');
    }

    public function update(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        $supModel = new Supplier();
        $supplier = $supModel->find($id);

        if (!$supplier) {
            $this->flash('error', 'Pemasok tidak ditemukan.');
            $this->redirect('/suppliers');
            return;
        }

        $validator = Validator::make($request->all(), [
            'code' => "required|min:2|max:50|unique:suppliers,code,{$id}",
            'name' => 'required|min:2|max:150',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/suppliers');
            return;
        }

        $code = strtoupper(trim((string)$request->post('code')));
        $name = trim((string)$request->post('name'));

        $supModel->update($id, [
            'code' => $code,
            'name' => $name,
            'contact_person' => $request->post('contact_person'),
            'phone' => $request->post('phone'),
            'email' => $request->post('email'),
            'address' => $request->post('address'),
        ]);

        $this->auditLog('UPDATE', 'suppliers', $id, $supplier, ['name' => $name], "Memperbarui pemasok {$name}");
        $this->flash('success', "Pemasok '{$name}' berhasil diperbarui.");
        $this->redirect('/suppliers');
    }
}
