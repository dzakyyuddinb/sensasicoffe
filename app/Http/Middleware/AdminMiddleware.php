<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memastikan pengguna login sebagai staff (admin atau kasir), sudah disetujui, dan aktif.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || !$user->isStaff()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($user->isPendingApproval()) {
            auth()->logout();
            return redirect()->route('admin.login')->with('error', 'Akun kasir Anda masih menunggu persetujuan Admin.');
        }

        if ($user->isRejected()) {
            auth()->logout();
            return redirect()->route('admin.login')->with('error', 'Permintaan akun kasir Anda ditolak oleh Admin.');
        }

        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('admin.login')->with('error', 'Akun Anda telah dinonaktifkan oleh Admin.');
        }

        return $next($request);
    }
}
