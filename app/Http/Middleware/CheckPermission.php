<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $key): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Anda harus login untuk mengakses halaman ini.');
        }

        // Admin selalu lolos, tidak perlu dicek ke tabel permissions
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Staff: cek ke tabel permissions, default false kalau key tidak ditemukan
        if (! Permission::isStaffAllowed($key)) {
            abort(403, 'Anda belum memiliki izin untuk mengakses fitur ini. Silakan hubungi Administrator untuk meminta akses.');
        }

        return $next($request);
    }
}
