<?php
// app/Middleware/AuthMiddleware.php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

class AuthMiddleware
{
    public function handle(Request $request): bool
    {
        if (!Auth::check()) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'message' => 'Sesi login telah berakhir. Silakan login kembali.'], 401);
            } else {
                Session::flash('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
                Response::redirect('/login');
            }
            return false;
        }
        return true;
    }
}
