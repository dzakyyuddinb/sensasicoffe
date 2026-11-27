<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CashierController extends Controller
{
    public function index()
    {
        $pendingCashiers = User::where('role', 'kasir')
            ->where('approval_status', 'pending')
            ->latest()
            ->get();

        $approvedCashiers = User::where('role', 'kasir')
            ->where('approval_status', 'approved')
            ->latest('approved_at')
            ->get();

        $rejectedCashiers = User::where('role', 'kasir')
            ->where('approval_status', 'rejected')
            ->latest()
            ->get();

        return view('admin.cashiers.index', compact('pendingCashiers', 'approvedCashiers', 'rejectedCashiers'));
    }

    public function approve(User $user)
    {
        abort_unless($user->isKasir(), 404);

        $user->update([
            'approval_status' => 'approved',
            'is_active'       => true,
            'approved_at'     => now(),
            'approved_by'     => Auth::id(),
        ]);

        return back()->with('success', "Akun kasir {$user->name} telah disetujui dan diaktifkan.");
    }

    public function reject(User $user)
    {
        abort_unless($user->isKasir(), 404);

        $user->update([
            'approval_status' => 'rejected',
            'is_active'       => false,
            'approved_at'     => null,
            'approved_by'     => Auth::id(),
        ]);

        return back()->with('success', "Permintaan akun kasir {$user->name} ditolak.");
    }

    public function toggle(User $user)
    {
        abort_unless($user->isKasir() && $user->isApproved(), 404);

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun kasir {$user->name} berhasil {$status}.");
    }

    public function destroy(User $user)
    {
        abort_unless($user->isKasir(), 404);

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun kasir {$name} berhasil dihapus.");
    }
}
