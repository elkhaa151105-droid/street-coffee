<?php
// app/Controllers/UserController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\User;
use App\Validators\Validator;

class UserController extends Controller
{
    public function index(Request $request): void
    {
        $userModel = new User();
        $users = $userModel->allUsers();

        $this->render('users.index', [
            'title' => 'Manajemen Pengguna Kasir & Owner',
            'users' => $users,
        ]);
    }

    public function store(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|min:3|max:50|unique:users,username',
            'name' => 'required|min:2|max:100',
            'role' => 'required|in:owner,kasir',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/users');
            return;
        }

        $username = strtolower(trim((string)$request->post('username')));
        $name = trim((string)$request->post('name'));
        $role = (string)$request->post('role');
        $password = (string)$request->post('password');

        $userModel = new User();
        $id = $userModel->insert([
            'username' => $username,
            'name' => $name,
            'role' => $role,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'is_active' => 1,
        ]);

        $this->auditLog('CREATE_USER', 'users', $id, null, ['username' => $username, 'role' => $role], "Membuat akun pengguna {$username}");
        $this->flash('success', "Akun pengguna '{$username}' berhasil dibuat.");
        $this->redirect('/users');
    }

    public function toggleActive(Request $request, array $params): void
    {
        $id = (int)$params['id'];
        if ($id === Auth::id()) {
            $this->flash('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            $this->redirect('/users');
            return;
        }

        $userModel = new User();
        $user = $userModel->find($id);
        if ($user) {
            $newStatus = (int)$user['is_active'] === 1 ? 0 : 1;
            $userModel->update($id, ['is_active' => $newStatus]);
            $this->auditLog('UPDATE_USER_STATUS', 'users', $id, ['active' => $user['is_active']], ['active' => $newStatus], "Mengubah status aktif user {$user['username']}");
            $this->flash('success', "Status akun '{$user['username']}' berhasil diubah.");
        }

        $this->redirect('/users');
    }
}
