<?php

namespace App\Http\Middleware;

use App\Models\Pengguna;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Di dalam method handle($request, Closure $next, ...$roles)
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var \App\Models\Pengguna $pengguna */
        $pengguna = Auth::user();

        if (!in_array($pengguna->role, $roles)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
