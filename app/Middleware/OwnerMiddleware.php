<?php
// app/Middleware/OwnerMiddleware.php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

class OwnerMiddleware
{
    public function handle(Request $request): bool
    {
        $authMiddleware = new AuthMiddleware();
        if (!$authMiddleware->handle($request)) {
            return false;
        }

        if (!Auth::isOwner()) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'message' => 'Akses ditolak. Fitur ini hanya untuk Owner.'], 403);
            } else {
                Session::flash('error', 'Akses ditolak. Halaman ini memerlukan hak akses Owner.');
                Response::redirect('/dashboard');
            }
            return false;
        }

        return true;
    }
}
