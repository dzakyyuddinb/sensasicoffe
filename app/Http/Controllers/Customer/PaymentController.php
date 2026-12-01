<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    /** Pakai akun Midtrans (penerima/QRIS) sesuai jenis pesanan: food / drink */
    private function useAccount(string $type): array
    {
        $acc = config('midtrans.accounts.' . $type) ?? [];
        Config::$serverKey = trim((string) ($acc['server_key'] ?? config('midtrans.server_key')));
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        Config::$is3ds = (bool) config('midtrans.is_3ds');
        Config::$curlOptions = [
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_HTTPHEADER     => [],
        ];
        Config::$appendNotifUrl = null;
        Config::$overrideNotifUrl = null;
        return $acc;
    }

    /** Bangun URL halaman checkout Snap Midtrans dari token */
    public function snapRedirectUrlFromToken(string $snapToken): string
    {
        $base = config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v4/redirection/'
            : 'https://app.sandbox.midtrans.com/snap/v4/redirection/';

        return $base . $snapToken;
    }

    /**
     * Buat transaksi Midtrans Snap (jika belum ada) dan kembalikan URL redirect langsung ke Snap Checkout.
     * Mengembalikan null jika server key belum dikonfigurasi (mis. environment testing).
     */
    public function createSnapRedirectUrl(Order $order): ?string
    {
        $order->loadMissing('items');
        $account = $this->useAccount($order->order_type ?? 'food');

        if (empty(Config::$serverKey)) {
            return null;
        }

        if ($order->midtrans_snap_token) {
            return $this->snapRedirectUrlFromToken($order->midtrans_snap_token);
        }

        // Paksa Midtrans mengirim webhook ke URL aplikasi kita (berguna meski URL di Dashboard belum terpasang / beda akun)
        $notifUrl = route('midtrans.notification');
        if (str_starts_with($notifUrl, 'https://') && !str_contains($notifUrl, 'localhost') && !str_contains($notifUrl, '127.0.0.1')) {
            Config::$overrideNotifUrl = $notifUrl;
        }

        $remainingMinutes = max(1, (int) ceil(now()->diffInSeconds($order->paymentDeadline(), false) / 60));

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_code,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => array_filter([
                'first_name' => $order->customer_name,
                'phone'      => $order->customer_phone,
            ]),
            'item_details' => $order->items->map(fn($item) => [
                'id'       => (string) $item->menu_id,
                'price'    => (int) $item->price,
                'quantity' => $item->quantity,
                'name'     => substr($item->menu_name, 0, 50),
            ])->toArray(),
            'enabled_payments' => $order->payment_method === 'qris'
                ? ['other_qris']
                : ['bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel', 'cimb_va', 'bsi_va'],
            'callbacks' => [
                'finish' => route('customer.order.success', $order->order_code),
            ],
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit'       => 'minute',
                'duration'   => $remainingMinutes,
            ],
        ];

        // Tambahkan PPN hanya bila ditagihkan
        if ($order->tax > 0) {
            $params['item_details'][] = [
                'id'       => 'TAX',
                'price'    => (int) $order->tax,
                'quantity' => 1,
                'name'     => 'PPN ' . rtrim(rtrim(number_format($order->tax_rate, 2, '.', ''), '0'), '.') . '%',
            ];
        }

        $tx = Snap::createTransaction($params);
        $snapToken = (string) ($tx->token ?? '');
        $redirectUrl = (string) ($tx->redirect_url ?? '');

        if ($snapToken !== '') {
            $order->update(['midtrans_snap_token' => $snapToken]);
        }

        return $redirectUrl !== '' ? $redirectUrl : ($snapToken !== '' ? $this->snapRedirectUrlFromToken($snapToken) : null);
    }

    /**
     * Sinkronkan status transaksi langsung ke API Midtrans.
     * Berguna saat webhook belum masuk (mis. testing lokal tanpa ngrok atau delay webhook).
     */
    public function syncOrderStatus(Order $order): void
    {
        if (app()->runningUnitTests() || $order->payment_method === 'cash' || $order->isPaid() || !$order->midtrans_snap_token) {
            return;
        }

        $account = $this->useAccount($order->order_type ?? 'food');
        if (empty($account['server_key'])) {
            return;
        }

        try {
            $status = Transaction::status($order->order_code);
            $txStatus = $status->transaction_status ?? null;
            $fraudStatus = $status->fraud_status ?? 'accept';
            $txId = $status->transaction_id ?? '';

            if (($txStatus === 'capture' && $fraudStatus === 'accept') || $txStatus === 'settlement') {
                $order->markPaidOnline($txId, (array) $status);
            } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'], true)) {
                $order->update([
                    'payment_status'    => 'failed',
                    'status'            => 'cancelled',
                    'midtrans_response' => (array) $status,
                ]);
            }
        } catch (\Throwable $e) {
            // 404 wajar jika pelanggan belum memilih kanal bayar di Snap
            Log::debug('Midtrans status check skipped for ' . $order->order_code . ': ' . $e->getMessage());
        }
    }

    public function page(string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)
            ->with('items')
            ->firstOrFail();

        // Cek langsung ke Midtrans jika token sudah ada (mengantisipasi redirect balik sebelum webhook masuk)
        $this->syncOrderStatus($order);
        $order->refresh();

        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.order.success', $orderCode);
        }

        // Tunai dibayar langsung ke kasir, tidak lewat Midtrans
        if ($order->payment_method === 'cash') {
            return redirect()->route('customer.order.success', $orderCode);
        }

        if ($order->status === 'cancelled' || $order->payment_status === 'failed') {
            return redirect()->route('customer.orders.show', $orderCode)
                ->with('error', 'Waktu pembayaran habis dan pesanan dibatalkan. Silakan pesan kembali.');
        }

        try {
            $redirectUrl = $this->createSnapRedirectUrl($order);
            if ($redirectUrl) {
                return redirect()->away($redirectUrl);
            }
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap redirect generation failed for ' . $orderCode . ': ' . $e->getMessage());
            return redirect()->route('customer.orders.show', $orderCode)
                ->with('error', 'Gagal membuka halaman pembayaran Midtrans. Silakan coba lagi.');
        }

        return redirect()->route('customer.orders.show', $orderCode)
            ->with('error', 'Konfigurasi Midtrans belum lengkap.');
    }

    /**
     * Midtrans Webhook / HTTP Notification callback.
     * Memverifikasi langsung signature_key SHA-512 dari payload Midtrans
     * tanpa memanggil Core API Transaction::status() agar tidak terkena HTTP 403.
     */
    public function notification(Request $request)
    {
        // Health-check GET/HEAD dari Dashboard atau browser
        if ($request->isMethod('get') || $request->isMethod('head')) {
            return response()->json(['status' => 'ok', 'service' => 'Sensasi Coffe Midtrans Webhook']);
        }

        try {
            $payload = $request->all();
            if (empty($payload)) {
                $raw = json_decode((string) $request->getContent(), true);
                if (is_array($raw)) {
                    $payload = $raw;
                }
            }

            $orderId = (string) ($payload['order_id'] ?? '');
            $statusCode = (string) ($payload['status_code'] ?? '');
            $grossAmount = (string) ($payload['gross_amount'] ?? '');
            $incomingSignature = (string) ($payload['signature_key'] ?? '');
            $transactionStatus = (string) ($payload['transaction_status'] ?? '');
            $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
            $transactionId = (string) ($payload['transaction_id'] ?? '');

            Log::info('Midtrans webhook received', [
                'order_id'           => $orderId,
                'status_code'        => $statusCode,
                'gross_amount'       => $grossAmount,
                'transaction_status' => $transactionStatus,
                'has_signature'      => $incomingSignature !== '',
            ]);

            // Terima ping uji coba "Test Notification" dari Dashboard Midtrans (tidak mengubah DB apa pun)
            if ($orderId === '' || str_starts_with(strtolower($orderId), 'payment_notif_test_')) {
                return response()->json(['message' => 'Test notification OK']);
            }

            if ($incomingSignature === '') {
                return response()->json(['message' => 'Invalid notification payload'], 400);
            }

            $order = Order::where('order_code', $orderId)->first();
            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            $account = $this->useAccount($order->order_type ?? 'food');
            // Midtrans Dashboard versi baru memisahkan "Signature Secret Key" dari "Server Key"
            $candidateKeys = array_values(array_unique(array_filter([
                trim((string) ($account['signature_key'] ?? '')),
                trim((string) config('midtrans.signature_key', '')),
                trim((string) config('midtrans.accounts.food.signature_key', '')),
                trim((string) config('midtrans.accounts.drink.signature_key', '')),
                trim((string) ($account['server_key'] ?? '')),
                trim((string) config('midtrans.server_key', '')),
                trim((string) config('midtrans.accounts.food.server_key', '')),
                trim((string) config('midtrans.accounts.drink.server_key', '')),
            ])));

            $sigValid = false;
            foreach ($candidateKeys as $key) {
                $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $key);
                if (hash_equals($expectedSignature, $incomingSignature)) {
                    $sigValid = true;
                    break;
                }
            }

            if (!$sigValid) {
                Log::warning('Midtrans invalid signature for order: ' . $orderId, [
                    'order_type'   => $order->order_type,
                    'keys_checked' => count($candidateKeys),
                    'key_lengths'  => array_map('strlen', $candidateKeys),
                ]);
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            // Pesanan yang sudah lunas tidak diturunkan statusnya
            if ($order->isPaid()) {
                return response()->json(['message' => 'Already paid']);
            }

            if (($transactionStatus === 'capture' && $fraudStatus === 'accept') || $transactionStatus === 'settlement') {
                // Lunas -> pesanan masuk ke kasir & kirim push FCM
                $order->markPaidOnline($transactionId, $payload);
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'], true)) {
                $order->update([
                    'payment_status'    => 'failed',
                    'status'            => 'cancelled',
                    'midtrans_response' => $payload,
                ]);
            } elseif ($transactionStatus === 'pending') {
                $order->update([
                    'payment_status'    => 'pending',
                    'midtrans_response' => $payload,
                ]);
            }

            return response()->json(['message' => 'Notification processed']);

        } catch (\Throwable $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return response()->json(['message' => 'Error processing notification'], 500);
        }
    }

    /**
     * Check payment status via AJAX polling
     */
    public function checkStatus(Request $request, string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)->firstOrFail();

        if ($request->boolean('sync')) {
            $this->syncOrderStatus($order);
            $order->refresh();
        }

        return response()->json([
            'payment_status' => $order->payment_status,
            'order_status'   => $order->status,
            'is_paid'        => $order->isPaid(),
            'is_expired'     => $order->status === 'cancelled',
            'redirect_url'   => $order->isPaid()
                ? route('customer.order.success', $orderCode)
                : ($order->status === 'cancelled' ? route('customer.orders.show', $orderCode) : null),
        ]);
    }
}
