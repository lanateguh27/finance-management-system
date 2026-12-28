<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    // Memeriksa apakah pengguna memiliki role yang diizinkan.
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        // Memastikan pengguna sudah login.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Mengambil role pengguna yang sedang login.
        $userRole = Auth::user()->role;

        // Memeriksa apakah role pengguna termasuk role yang diizinkan.
        if (!in_array($userRole, $roles)) {

            // Menolak akses jika role tidak sesuai.
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        // Melanjutkan request jika pengguna memiliki izin.
        return $next($request);
    }
}
