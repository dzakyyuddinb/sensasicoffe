<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hanya Super Admin (role admin + divisi "all") untuk pengaturan global (PPN, QR Meja).
 */
class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || !$user->isSuperAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak. Fitur ini khusus Super Admin.'], 403);
            }
            abort(403, 'Akses ditolak. Halaman ini khusus Super Admin.');
        }

        return $next($request);
    }
}
