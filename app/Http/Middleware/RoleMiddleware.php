<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pemisah hak akses ketat antara role 'admin' dan 'kasir'.
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = auth()->user();

        if (!$user || $user->role !== $role) {
            $label = $role === 'admin' ? 'Admin' : 'Kasir';
            if ($request->expectsJson()) {
                return response()->json(['message' => "Akses ditolak. Fitur ini khusus untuk {$label}."], 403);
            }
            abort(403, "Akses ditolak. Halaman ini khusus untuk {$label}.");
        }

        return $next($request);
    }
}
