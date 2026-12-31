<?php
// app/Middleware/CsrfMiddleware.php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

class CsrfMiddleware
{
    public function handle(Request $request): bool
    {
        if ($request->isPost()) {
            $token = $request->post('_csrf_token')
                ?? $request->json('_csrf_token')
                ?? $request->header('X-CSRF-TOKEN');

            if (!Session::validateCsrf(is_string($token) ? $token : null)) {
                if ($request->isAjax()) {
                    Response::json([
                        'success' => false,
                        'message' => 'Token CSRF tidak valid atau kedaluwarsa. Silakan muat ulang halaman.'
                    ], 403);
                } else {
                    Session::flash('error', 'Validasi keamanan gagal (Token CSRF kedaluwarsa). Silakan coba lagi.');
                    Response::redirect($request->safeReferer('/dashboard'));
                }
                return false;
            }
        }

        return true;
    }
}
