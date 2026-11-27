<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class TableController extends Controller
{
    /** Dibuka saat pelanggan scan QR di meja: /meja/{number} */
    public function scan(string $number)
    {
        if (!ctype_digit($number) || (int) $number < 1 || (int) $number > Setting::tableCount()) {
            abort(404);
        }

        session(['table_number' => (string) (int) $number]);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Selamat datang! Anda berada di Meja ' . (int) $number . '.');
    }

    /** Hapus nomor meja hasil scan agar bisa diisi manual */
    public function reset()
    {
        session()->forget('table_number');

        return redirect()->route('customer.checkout')
            ->with('success', 'Nomor meja dihapus. Silakan isi manual.');
    }
}
