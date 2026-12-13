<?php

namespace App\Http\Middleware;

use App\Models\OperatorPermission;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOperatorHasPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $feature
    ): Response {
        $user = $request->user();

        // Admin selalu mendapatkan akses penuh
        if ($user && $user->isAdmin()) {
            return $next($request);
        }

        // Pastikan pengguna sudah login dan merupakan Operator
        if (!$user || !$user->isOperator()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Periksa izin fitur Operator
        $permission = OperatorPermission::where('feature', $feature)->first();

        // Jika izin tidak ditemukan atau dinonaktifkan, tolak akses
        if (!$permission || !$permission->is_enabled) {
            abort(403, 'Akses ke fitur ini tidak diizinkan oleh Administrator.');
        }

        return $next($request);
    }
}
