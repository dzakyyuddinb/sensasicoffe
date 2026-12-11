<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Batalkan pesanan QRIS/Transfer yang tidak dibayar dalam batas waktu (stok otomatis kembali)
Artisan::command('orders:expire-unpaid', function () {
    $n = Order::expireUnpaid();
    $this->info("$n pesanan kedaluwarsa dibatalkan.");
})->purpose('Cancel unpaid online orders past the payment deadline');

Schedule::command('orders:expire-unpaid')->everyMinute();

// Buat akun Admin baru lewat terminal (default: Super Admin / semua divisi)
Artisan::command('admin:create {--name=} {--email=} {--password=} {--division=all}', function () {
    $name = $this->option('name') ?: $this->ask('Nama Admin');
    $email = strtolower(trim($this->option('email') ?: $this->ask('Email Admin')));
    $password = $this->option('password') ?: $this->secret('Password Admin (minimal 8 karakter)');
    $division = strtolower(trim((string) ($this->option('division') ?: 'all')));

    $validator = Validator::make(
        ['name' => $name, 'email' => $email, 'password' => $password, 'division' => $division],
        [
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'division' => 'required|in:all,food,drink',
        ]
    );

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $err) {
            $this->error($err);
        }
        return 1;
    }

    $admin = User::create([
        'name'            => $name,
        'email'           => $email,
        'password'        => Hash::make($password),
        'role'            => 'admin',
        'division'        => $division,
        'is_active'       => true,
        'approval_status' => 'approved',
        'approved_at'     => now(),
    ]);

    $this->info("Akun {$admin->panel_label} berhasil dibuat: {$admin->name} ({$admin->email})");
    return 0;
})->purpose('Create a new Admin account via CLI');
