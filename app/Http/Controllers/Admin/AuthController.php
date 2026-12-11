<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->canAccessPanel()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $loginAs = $request->validate([
            'login_as' => 'nullable|in:kasir,admin',
        ])['login_as'] ?? null;

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->isStaff()) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun tidak memiliki akses panel.'])->onlyInput('email', 'login_as');
            }

            if ($loginAs && $user->role !== $loginAs) {
                Auth::logout();
                $targetTab = $user->isAdmin() ? 'Admin' : 'Kasir';
                return back()->withErrors([
                    'email' => "Akun ini adalah akun {$targetTab}. Silakan pilih tab {$targetTab} untuk masuk.",
                ])->onlyInput('email', 'login_as');
            }

            if ($user->isPendingApproval()) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda masih menunggu persetujuan Admin.'])->onlyInput('email', 'login_as');
            }

            if ($user->isRejected()) {
                Auth::logout();
                return back()->withErrors(['email' => 'Permintaan akun Anda ditolak oleh Admin.'])->onlyInput('email', 'login_as');
            }

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda telah dinonaktifkan oleh Admin.'])->onlyInput('email', 'login_as');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email', 'login_as');
    }

    /** Formulir pendaftaran akun kasir (password ditentukan oleh kasir, Admin hanya approval) */
    public function showRegister()
    {
        if (Auth::check() && Auth::user()->canAccessPanel()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'nullable|in:kasir,admin',
            'division' => 'required|in:food,drink',
        ], [
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'division.required'  => 'Pilih divisi Makanan atau Minuman.',
            'division.in'        => 'Divisi harus Makanan atau Minuman.',
        ]);

        $role = $validated['role'] ?? 'kasir';

        User::create([
            'name'            => $validated['name'],
            'email'           => strtolower($validated['email']),
            'password'        => Hash::make($validated['password']),
            'role'            => $role,
            'division'        => $validated['division'],
            'approval_status' => 'pending',
            'is_active'       => false,
        ]);

        $roleLabel = $role === 'admin' ? 'Admin' : 'Kasir';
        $divLabel = $validated['division'] === 'drink' ? 'Minuman' : 'Makanan';

        return redirect()->route('admin.login')
            ->with('success', "Permintaan akun {$roleLabel} divisi {$divLabel} berhasil dikirim. Tunggu persetujuan sebelum login.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar.');
    }
}
