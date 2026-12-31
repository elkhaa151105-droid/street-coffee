<?php
// app/Controllers/AuthController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\User;
use App\Validators\Validator;

class AuthController extends Controller
{
    public function showLogin(Request $request): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
            return;
        }

        $this->render('auth.login', ['title' => 'Login Kasir & Owner'], 'auth');
    }

    public function login(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            $this->flash('error', $validator->firstError());
            $this->redirect('/login');
            return;
        }

        $username = trim((string)$request->post('username'));
        $password = (string)$request->post('password');

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->flash('error', 'Username atau password tidak sesuai.');
            $this->redirect('/login');
            return;
        }

        if ((int)$user['is_active'] !== 1) {
            $this->flash('error', 'Akun Anda sedang dinonaktifkan. Hubungi Owner.');
            $this->redirect('/login');
            return;
        }

        Auth::login($user);
        $this->auditLog('LOGIN', 'users', (int)$user['id'], null, null, 'User berhasil login ke sistem.');

        $this->flash('success', "Selamat datang kembali, {$user['name']}!");
        $this->redirect('/dashboard');
    }

    public function logout(Request $request): void
    {
        if (Auth::check()) {
            $this->auditLog('LOGOUT', 'users', Auth::id(), null, null, 'User logout dari sistem.');
            Auth::logout();
            $this->flash('success', 'Anda telah berhasil keluar dari sistem.');
        }

        $this->redirect('/login');
    }
}
