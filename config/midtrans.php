<?php

/*
|--------------------------------------------------------------------------
| [MIDTRANS - DINONAKTIFKAN SEMENTARA]
| Pembayaran QRIS saat ini memakai QRIS Statis GoPay Merchant per divisi.
| File konfigurasi ini dipertahankan agar mudah diaktifkan kembali bila perlu.
|--------------------------------------------------------------------------
*/

$defaultServer = trim((string) env('MIDTRANS_SERVER_KEY', ''));
$defaultClient = trim((string) env('MIDTRANS_CLIENT_KEY', ''));
$defaultSignature = trim((string) env('MIDTRANS_SIGNATURE_KEY', ''));

return [
    'server_key' => $defaultServer,
    'client_key' => $defaultClient,
    'signature_key' => $defaultSignature,
    'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    'is_sanitized' => filter_var(env('MIDTRANS_IS_SANITIZED', true), FILTER_VALIDATE_BOOLEAN),
    'is_3ds' => filter_var(env('MIDTRANS_IS_3DS', true), FILTER_VALIDATE_BOOLEAN),

    // Akun Midtrans (penerima/QRIS) terpisah untuk makanan dan minuman.
    // Jika key khusus tidak diisi, memakai key default di atas.
    'accounts' => [
        'food' => [
            'server_key' => trim((string) env('MIDTRANS_FOOD_SERVER_KEY', '')) ?: $defaultServer,
            'client_key' => trim((string) env('MIDTRANS_FOOD_CLIENT_KEY', '')) ?: $defaultClient,
            'signature_key' => trim((string) env('MIDTRANS_FOOD_SIGNATURE_KEY', '')) ?: $defaultSignature,
        ],
        'drink' => [
            'server_key' => trim((string) env('MIDTRANS_DRINK_SERVER_KEY', '')) ?: $defaultServer,
            'client_key' => trim((string) env('MIDTRANS_DRINK_CLIENT_KEY', '')) ?: $defaultClient,
            'signature_key' => trim((string) env('MIDTRANS_DRINK_SIGNATURE_KEY', '')) ?: $defaultSignature,
        ],
    ],
];
