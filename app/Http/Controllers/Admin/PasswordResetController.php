<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Masukkan alamat email akun Anda.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            Log::error('Failed to send password reset email: ' . $e->getMessage());
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Gagal mengirim email reset password. Pastikan konfigurasi email (SMTP) server sudah aktif.');
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Link reset password sudah dikirim ke email Anda. Periksa Kotak Masuk atau folder Spam.');
        }

        $msg = match ($status) {
            Password::INVALID_USER      => 'Email tersebut tidak terdaftar di Sensasi Coffe.',
            Password::RESET_THROTTLED   => 'Tunggu sebentar sebelum meminta link reset password lagi.',
            default                     => 'Gagal mengirim link reset password. Coba lagi.',
        };

        return back()->withInput($request->only('email'))->withErrors(['email' => $msg]);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('admin.login')
                ->with('success', 'Password berhasil diatur ulang! Silakan login dengan password baru Anda.');
        }

        $msg = match ($status) {
            Password::INVALID_TOKEN => 'Tautan reset password tidak valid atau sudah kedaluwarsa. Minta tautan baru.',
            Password::INVALID_USER  => 'Email tidak ditemukan.',
            default                 => 'Gagal mengatur ulang password. Silakan coba lagi.',
        };

        return back()->withInput($request->only('email'))->withErrors(['email' => $msg]);
    }
}
