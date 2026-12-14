<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use App\Services\FcmService;
use Illuminate\Http\Request;
// [MIDTRANS - DINONAKTIFKAN SEMENTARA, BUKA KOMENTAR JIKA DIPAKAI LAGI]
// use Illuminate\Support\Facades\Log;
// use Midtrans\Config;
// use Midtrans\Snap;
// use Midtrans\Notification;
// use Midtrans\Transaction;

class PaymentController extends Controller
{
    /**
     * Ambil konteks pembayaran berantai saat customer memesan Makanan + Minuman sekaligus via QRIS.
     */
    public static function resolveSplitContext(Order $currentOrder): array
    {
        $batchCodes = session('pending_payment_codes', []);
        if (!in_array($currentOrder->order_code, $batchCodes, true)) {
            $batchCodes = session('last_checkout_batch', []);
            if (!in_array($currentOrder->order_code, $batchCodes, true)) {
                $batchCodes = [];
            }
        }

        $batchOrders = !empty($batchCodes)
            ? Order::whereIn('order_code', $batchCodes)
                ->get()
                ->sortBy(fn($o) => array_search($o->order_code, $batchCodes, true))
                ->values()
            : collect();

        $nextUnpaidOrder = $batchOrders->first(
            fn($o) => $o->order_code !== $currentOrder->order_code && $o->isAwaitingPayment()
        );

        $completedSiblings = $batchOrders->filter(
            fn($o) => $o->order_code !== $currentOrder->order_code && ($o->isQueued() || $o->isPaid())
        )->values();

        $stepTotal = $batchOrders->count();
        $idx = $batchOrders->search(fn($o) => $o->order_code === $currentOrder->order_code);
        $stepCurrent = $idx !== false ? ($idx + 1) : 1;

        return [
            'nextUnpaidOrder'   => $nextUnpaidOrder,
            'batchOrders'       => $batchOrders,
            'completedSiblings' => $completedSiblings,
            'stepCurrent'       => $stepCurrent,
            'stepTotal'         => $stepTotal,
        ];
    }

    /**
     * Halaman Pembayaran QRIS (per divisi makanan / minuman).
     */
    public function page(string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)
            ->with('items')
            ->firstOrFail();

        if ($order->isPaid()) {
            return redirect()->route('customer.order.success', $orderCode);
        }

        // Tunai dibayar langsung ke kasir, tidak lewat halaman QRIS
        if ($order->payment_method === 'cash') {
            return redirect()->route('customer.order.success', $orderCode);
        }

        if ($order->isCancelled() || $order->payment_status === 'failed') {
            return redirect()->route('customer.orders.show', $orderCode)
                ->with('error', 'Waktu pembayaran habis dan pesanan dibatalkan. Silakan pesan kembali.');
        }

        // Jika pelanggan sudah menekan "Saya Sudah Bayar", arahkan ke pembayaran berikutnya (jika ada) atau halaman sukses
        if ($order->isQueued()) {
            $ctx = self::resolveSplitContext($order);
            if ($ctx['nextUnpaidOrder']) {
                return redirect()->route('customer.payment.page', $ctx['nextUnpaidOrder']->order_code);
            }
            return redirect()->route('customer.order.success', $orderCode);
        }

        $qris = Setting::qris($order->order_type ?? 'food');
        $splitContext = self::resolveSplitContext($order);

        return view('customer.payment', array_merge([
            'order' => $order,
            'qris'  => $qris,
        ], $splitContext));
    }

    /**
     * Pelanggan menekan "Saya Sudah Bayar" (+ opsional unggah bukti transfer QRIS).
     * Jika masih ada pesanan pasangan (mis. Minuman setelah Makanan), langsung arahkan ke halaman pembayarannya.
     */
    public function confirmStaticPayment(Request $request, string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)->firstOrFail();

        if ($order->isCancelled() || $order->payment_status === 'failed') {
            return redirect()->route('customer.orders.show', $orderCode)
                ->with('error', 'Waktu pembayaran habis dan pesanan dibatalkan. Silakan pesan kembali.');
        }

        if ($order->isPaid()) {
            return redirect()->route('customer.order.success', $orderCode);
        }

        $request->validate([
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
        }

        $wasQueued = $order->isQueued();
        $order->submitStaticQrisPayment($proofPath);

        if (!$wasQueued) {
            app(FcmService::class)->notifyNewOrder($order->fresh());
        }

        // Cek apakah ada tagihan QRIS pasangan dari checkout yang sama (mis. setelah bayar Makanan -> langsung bayar Minuman)
        $ctx = self::resolveSplitContext($order);
        if ($ctx['nextUnpaidOrder']) {
            $doneLabel = $order->order_type === 'drink' ? 'Minuman' : 'Makanan';
            $nextOrder = $ctx['nextUnpaidOrder'];
            $nextLabel = $nextOrder->order_type === 'drink' ? 'Minuman' : 'Makanan';

            return redirect()->route('customer.payment.page', $nextOrder->order_code)
                ->with('success', "Pembayaran {$doneLabel} terkirim ke kasir! Sekarang lanjutkan pembayaran QRIS untuk {$nextLabel}.");
        }

        session()->forget('pending_payment_codes');

        return redirect()->route('customer.order.success', $orderCode)
            ->with('success', 'Konfirmasi pembayaran dikirim! Kasir sedang memverifikasi pembayaran QRIS Anda.');
    }

    /**
     * Check payment status via AJAX polling
     */
    public function checkStatus(Request $request, string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)->firstOrFail();

        // [MIDTRANS - DINONAKTIFKAN SEMENTARA]
        // if ($request->boolean('sync')) {
        //     $this->syncOrderStatus($order);
        //     $order->refresh();
        // }

        $isSubmitted = $order->payment_method === 'qris' && $order->isQueued() && !$order->isPaid();

        return response()->json([
            'payment_status' => $order->payment_status,
            'order_status'   => $order->status,
            'is_paid'        => $order->isPaid(),
            'is_submitted'   => $isSubmitted,
            'is_expired'     => $order->status === 'cancelled',
            'redirect_url'   => ($order->isPaid() || $isSubmitted)
                ? route('customer.order.success', $orderCode)
                : ($order->status === 'cancelled' ? route('customer.orders.show', $orderCode) : null),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | [MIDTRANS - DINONAKTIFKAN SEMENTARA]
    | Kode Midtrans Snap & Webhook disimpan di bawah ini (dikomentari).
    | Buka komentar di file ini, CheckoutController.php, routes/web.php,
    | dan .env jika suatu saat ingin mengaktifkan Midtrans kembali.
    |--------------------------------------------------------------------------
    |
    | private function useAccount(string $type): array
    | {
    |     $acc = config('midtrans.accounts.' . $type) ?? [];
    |     Config::$serverKey = trim((string) ($acc['server_key'] ?? config('midtrans.server_key')));
    |     Config::$isProduction = (bool) config('midtrans.is_production');
    |     Config::$isSanitized = (bool) config('midtrans.is_sanitized');
    |     Config::$is3ds = (bool) config('midtrans.is_3ds');
    |     Config::$curlOptions = [
    |         CURLOPT_CONNECTTIMEOUT => 5,
    |         CURLOPT_TIMEOUT        => 8,
    |         CURLOPT_HTTPHEADER     => [],
    |     ];
    |     Config::$appendNotifUrl = null;
    |     Config::$overrideNotifUrl = null;
    |     return $acc;
    | }
    |
    | public function snapRedirectUrlFromToken(string $snapToken): string
    | {
    |     $base = config('midtrans.is_production')
    |         ? 'https://app.midtrans.com/snap/v4/redirection/'
    |         : 'https://app.sandbox.midtrans.com/snap/v4/redirection/';
    |
    |     return $base . $snapToken;
    | }
    |
    | public function createSnapRedirectUrl(Order $order): ?string
    | {
    |     $order->loadMissing('items');
    |     $this->useAccount($order->order_type ?? 'food');
    |
    |     if (empty(Config::$serverKey)) {
    |         return null;
    |     }
    |
    |     if ($order->midtrans_snap_token) {
    |         return $this->snapRedirectUrlFromToken($order->midtrans_snap_token);
    |     }
    |
    |     $notifUrl = route('midtrans.notification');
    |     if (str_starts_with($notifUrl, 'https://') && !str_contains($notifUrl, 'localhost') && !str_contains($notifUrl, '127.0.0.1')) {
    |         Config::$overrideNotifUrl = $notifUrl;
    |     }
    |
    |     $remainingMinutes = max(1, (int) ceil(now()->diffInSeconds($order->paymentDeadline(), false) / 60));
    |
    |     $params = [
    |         'transaction_details' => [
    |             'order_id'     => $order->order_code,
    |             'gross_amount' => (int) $order->total_amount,
    |         ],
    |         'customer_details' => array_filter([
    |             'first_name' => $order->customer_name,
    |             'phone'      => $order->customer_phone,
    |         ]),
    |         'item_details' => $order->items->map(fn($item) => [
    |             'id'       => (string) $item->menu_id,
    |             'price'    => (int) $item->price,
    |             'quantity' => $item->quantity,
    |             'name'     => substr($item->menu_name, 0, 50),
    |         ])->toArray(),
    |         'enabled_payments' => ['other_qris'],
    |         'callbacks' => [
    |             'finish' => route('customer.order.success', $order->order_code),
    |         ],
    |         'expiry' => [
    |             'start_time' => now()->format('Y-m-d H:i:s O'),
    |             'unit'       => 'minute',
    |             'duration'   => $remainingMinutes,
    |         ],
    |     ];
    |
    |     if ($order->tax > 0) {
    |         $params['item_details'][] = [
    |             'id'       => 'TAX',
    |             'price'    => (int) $order->tax,
    |             'quantity' => 1,
    |             'name'     => 'PPN ' . rtrim(rtrim(number_format($order->tax_rate, 2, '.', ''), '0'), '.') . '%',
    |         ];
    |     }
    |
    |     $tx = Snap::createTransaction($params);
    |     $snapToken = (string) ($tx->token ?? '');
    |     $redirectUrl = (string) ($tx->redirect_url ?? '');
    |
    |     if ($snapToken !== '') {
    |         $order->update(['midtrans_snap_token' => $snapToken]);
    |     }
    |
    |     return $redirectUrl !== '' ? $redirectUrl : ($snapToken !== '' ? $this->snapRedirectUrlFromToken($snapToken) : null);
    | }
    |
    | public function syncOrderStatus(Order $order): void
    | {
    |     if (app()->runningUnitTests() || $order->payment_method === 'cash' || $order->isPaid() || !$order->midtrans_snap_token) {
    |         return;
    |     }
    |
    |     $account = $this->useAccount($order->order_type ?? 'food');
    |     if (empty($account['server_key'])) {
    |         return;
    |     }
    |
    |     try {
    |         $status = Transaction::status($order->order_code);
    |         $txStatus = $status->transaction_status ?? null;
    |         $fraudStatus = $status->fraud_status ?? 'accept';
    |         $txId = $status->transaction_id ?? '';
    |
    |         if (($txStatus === 'capture' && $fraudStatus === 'accept') || $txStatus === 'settlement') {
    |             $order->markPaidOnline($txId, (array) $status);
    |         } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'], true)) {
    |             $order->update([
    |                 'payment_status'    => 'failed',
    |                 'status'            => 'cancelled',
    |                 'midtrans_response' => (array) $status,
    |             ]);
    |         }
    |     } catch (\Throwable $e) {
    |         Log::debug('Midtrans status check skipped for ' . $order->order_code . ': ' . $e->getMessage());
    |     }
    | }
    |
    | public function notification(Request $request)
    | {
    |     if ($request->isMethod('get') || $request->isMethod('head')) {
    |         return response()->json(['status' => 'ok', 'service' => 'Sensasi Coffe Midtrans Webhook']);
    |     }
    |
    |     try {
    |         $payload = $request->all();
    |         if (empty($payload)) {
    |             $raw = json_decode((string) $request->getContent(), true);
    |             if (is_array($raw)) {
    |                 $payload = $raw;
    |             }
    |         }
    |
    |         $orderId = (string) ($payload['order_id'] ?? '');
    |         $statusCode = (string) ($payload['status_code'] ?? '');
    |         $grossAmount = (string) ($payload['gross_amount'] ?? '');
    |         $incomingSignature = (string) ($payload['signature_key'] ?? '');
    |         $transactionStatus = (string) ($payload['transaction_status'] ?? '');
    |         $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
    |         $transactionId = (string) ($payload['transaction_id'] ?? '');
    |
    |         if ($orderId === '' || str_starts_with(strtolower($orderId), 'payment_notif_test_')) {
    |             return response()->json(['message' => 'Test notification OK']);
    |         }
    |
    |         if ($incomingSignature === '') {
    |             return response()->json(['message' => 'Invalid notification payload'], 400);
    |         }
    |
    |         $order = Order::where('order_code', $orderId)->first();
    |         if (!$order) {
    |             return response()->json(['message' => 'Order not found'], 404);
    |         }
    |
    |         $account = $this->useAccount($order->order_type ?? 'food');
    |         $candidateKeys = array_values(array_unique(array_filter([
    |             trim((string) ($account['signature_key'] ?? '')),
    |             trim((string) config('midtrans.signature_key', '')),
    |             trim((string) config('midtrans.accounts.food.signature_key', '')),
    |             trim((string) config('midtrans.accounts.drink.signature_key', '')),
    |             trim((string) ($account['server_key'] ?? '')),
    |             trim((string) config('midtrans.server_key', '')),
    |             trim((string) config('midtrans.accounts.food.server_key', '')),
    |             trim((string) config('midtrans.accounts.drink.server_key', '')),
    |         ])));
    |
    |         $sigValid = false;
    |         foreach ($candidateKeys as $key) {
    |             $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $key);
    |             if (hash_equals($expectedSignature, $incomingSignature)) {
    |                 $sigValid = true;
    |                 break;
    |             }
    |         }
    |
    |         if (!$sigValid) {
    |             return response()->json(['message' => 'Invalid signature'], 403);
    |         }
    |
    |         if ($order->isPaid()) {
    |             return response()->json(['message' => 'Already paid']);
    |         }
    |
    |         if (($transactionStatus === 'capture' && $fraudStatus === 'accept') || $transactionStatus === 'settlement') {
    |             $order->markPaidOnline($transactionId, $payload);
    |         } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'], true)) {
    |             $order->update([
    |                 'payment_status'    => 'failed',
    |                 'status'            => 'cancelled',
    |                 'midtrans_response' => $payload,
    |             ]);
    |         } elseif ($transactionStatus === 'pending') {
    |             $order->update([
    |                 'payment_status'    => 'pending',
    |                 'midtrans_response' => $payload,
    |             ]);
    |         }
    |
    |         return response()->json(['message' => 'Notification processed']);
    |     } catch (\Throwable $e) {
    |         Log::error('Midtrans notification error: ' . $e->getMessage());
    |         return response()->json(['message' => 'Error processing notification'], 500);
    |     }
    | }
    */
}
