<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Persetujuan & pengelolaan akun.
 * - Super Admin: semua akun Admin divisi & Kasir
 * - Admin divisi (Makanan/Minuman): hanya Kasir pada divisinya
 */
class CashierController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        $base = fn() => User::manageableBy($admin);

        $pendingCashiers = $base()->where('approval_status', 'pending')->latest()->get();
        $approvedCashiers = $base()->where('approval_status', 'approved')->latest('approved_at')->get();
        $rejectedCashiers = $base()->where('approval_status', 'rejected')->latest()->get();

        return view('admin.cashiers.index', compact('pendingCashiers', 'approvedCashiers', 'rejectedCashiers'));
    }

    private function manageable(User $user): void
    {
        abort_unless(Auth::user()->canManageAccount($user), 403, 'Anda tidak berwenang mengelola akun ini.');
    }

    private function accountLabel(User $user): string
    {
        return ($user->isAdmin() ? 'Admin' : 'Kasir') . ' ' . $user->divisionLabel();
    }

    public function approve(User $user)
    {
        $this->manageable($user);

        $user->update([
            'approval_status' => 'approved',
            'is_active'       => true,
            'approved_at'     => now(),
            'approved_by'     => Auth::id(),
        ]);

        return back()->with('success', "Akun {$this->accountLabel($user)} ({$user->name}) telah disetujui dan diaktifkan.");
    }

    public function reject(User $user)
    {
        $this->manageable($user);

        $user->update([
            'approval_status' => 'rejected',
            'is_active'       => false,
            'approved_at'     => null,
            'approved_by'     => Auth::id(),
        ]);

        return back()->with('success', "Permintaan akun {$this->accountLabel($user)} ({$user->name}) ditolak.");
    }

    public function toggle(User $user)
    {
        $this->manageable($user);
        abort_unless($user->isApproved(), 404);

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }

    public function destroy(User $user)
    {
        $this->manageable($user);

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$name} berhasil dihapus.");
    }
}
