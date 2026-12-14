<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    private const CART_KEY = 'cart';

    public function index()
    {
        Order::expireUnpaid();

        $cart = session(self::CART_KEY);
        if (empty($cart['items'])) {
            return redirect()->route('customer.dashboard')->with('error', 'Keranjang Anda kosong.');
        }

        // Hitung ulang PPN sesuai pengaturan terbaru
        $tax = Setting::calcTax((float) ($cart['subtotal'] ?? 0));
        $cart['tax'] = $tax['amount'];
        $cart['tax_waived'] = $tax['waived'];
        $cart['tax_rate'] = $tax['rate'];
        $cart['tax_enabled'] = $tax['enabled'];
        $cart['total'] = ($cart['subtotal'] ?? 0) + $tax['amount'];

        // Kelompokkan per jenis untuk ringkasan pembayaran terpisah
        $menus = Menu::with('category')->whereIn('id', array_keys($cart['items']))->get()->keyBy('id');
        $groups = ['food' => 0, 'drink' => 0];
        foreach ($cart['items'] as $id => $item) {
            $type = $menus[$id]->category->type ?? 'food';
            $groups[$type] += $item['subtotal'];
        }
        $groups = array_filter($groups);

        $scannedTable = session('table_number');
        $qrisMissing = collect(array_keys($groups))
            ->filter(fn($type) => !Setting::hasQris($type))
            ->values()
            ->all();

        return view('customer.checkout', compact('cart', 'groups', 'scannedTable', 'qrisMissing'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => 'nullable|string|max:20',
            'table_number'     => 'required|string|max:10',
            'payment_method'   => 'required|in:qris,cash',
            'notes'            => 'nullable|string|max:500',
        ]);

        // Jika pelanggan masuk lewat scan QR meja, nomor meja dipakai dari QR (tidak bisa diubah)
        if (session('table_number')) {
            $validated['table_number'] = (string) session('table_number');
        }

        $cart = session(self::CART_KEY);
        if (empty($cart['items'])) {
            return redirect()->route('customer.dashboard')->with('error', 'Keranjang Anda kosong.');
        }

        DB::beginTransaction();
        try {
            // Kunci baris menu agar stok konsisten
            $menus = Menu::with('category')
                ->whereIn('id', array_keys($cart['items']))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Validasi stok & kelompokkan per jenis (food / drink)
            $groups = [];
            foreach ($cart['items'] as $id => $item) {
                $menu = $menus->get($id);
                if (!$menu || !$menu->is_available || $menu->stock < $item['quantity']) {
                    DB::rollBack();
                    $left = $menu ? $menu->stock . ' ' . $menu->stock_unit_label : '0';
                    return redirect()->route('customer.cart.index')
                        ->with('error', 'Stok "' . $item['name'] . '" tidak mencukupi (tersisa ' . $left . '). Silakan sesuaikan keranjang.');
                }
                $groups[$menu->category->type][] = $item;
            }

            // Urutkan agar Makanan diproses lebih dulu, lalu Minuman
            if (isset($groups['food'], $groups['drink'])) {
                $groups = ['food' => $groups['food'], 'drink' => $groups['drink']];
            }

            $isCash = $validated['payment_method'] === 'cash';

            $orders = [];
            foreach ($groups as $type => $items) {
                $subtotal = collect($items)->sum('subtotal');
                $tax      = Setting::calcTax((float) $subtotal);

                $order = Order::create([
                    'order_code'      => Order::generateOrderCode(),
                    'order_type'      => $type,
                    'stock_deducted'  => true,
                    'customer_name'   => $validated['customer_name'],
                    'customer_phone'  => $validated['customer_phone'] ?? null,
                    'table_number'    => $validated['table_number'],
                    'status'          => 'pending',
                    'payment_method'  => $validated['payment_method'],
                    'payment_status'  => $isCash ? 'pending' : 'unpaid',
                    // Tunai langsung masuk ke kasir; QRIS/Transfer baru masuk setelah lunas
                    'queued_at'       => $isCash ? now() : null,
                    'subtotal'        => $subtotal,
                    'tax'             => $tax['amount'],
                    'tax_rate'        => $tax['rate'],
                    'tax_enabled'     => $tax['enabled'],
                    'total_amount'    => $subtotal + $tax['amount'],
                    'notes'           => $validated['notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'menu_id'   => $item['menu_id'],
                        'menu_name' => $item['name'],
                        'price'     => $item['price'],
                        'quantity'  => $item['quantity'],
                        'subtotal'  => $item['subtotal'],
                        'notes'     => $item['notes'] ?? '',
                    ]);
                    // Kurangi stok
                    $menus[$item['menu_id']]->decrement('stock', $item['quantity']);
                }

                $orders[] = $order;
            }

            DB::commit();
            session()->forget(self::CART_KEY);

            // Simpan ke session agar customer bisa melacak pesanan
            $recentOrders = session('recent_orders', []);
            foreach ($orders as $o) {
                if (!in_array($o->order_code, $recentOrders)) {
                    $recentOrders[] = $o->order_code;
                }
            }
            session(['recent_orders' => $recentOrders, 'last_order_code' => $orders[0]->order_code]);

            $first = $orders[0];
            $split = count($orders) > 1;

            if ($isCash) {
                $fcm = app(\App\Services\FcmService::class);
                foreach ($orders as $o) {
                    $fcm->notifyNewOrder($o);
                }

                if ($split) {
                    return redirect()->route('customer.orders.index')
                        ->with('success', 'Pesanan makanan & minuman dibuat terpisah. Tunjukkan kode pesanan ke kasir lalu bayar tunai.');
                }
                return redirect()->route('customer.order.success', $first->order_code);
            }

            // QRIS: arahkan ke halaman QRIS divisi pertama; simpan batch agar otomatis lanjut ke pembayaran kedua
            if ($split) {
                $batchCodes = collect($orders)->pluck('order_code')->values()->all();
                session([
                    'pending_payment_codes' => $batchCodes,
                    'last_checkout_batch'   => $batchCodes,
                ]);
                $firstLabel = $first->order_type === 'drink' ? 'Minuman' : 'Makanan';
                $secondLabel = $orders[1]->order_type === 'drink' ? 'Minuman' : 'Makanan';
                session()->flash('success', "Pesanan dipisah menjadi 2 tagihan QRIS ({$firstLabel} & {$secondLabel}). Selesaikan {$firstLabel} dulu, setelah itu langsung diarahkan ke pembayaran {$secondLabel}.");
            } else {
                session()->forget(['pending_payment_codes', 'last_checkout_batch']);
            }

            // [MIDTRANS - DINONAKTIFKAN SEMENTARA, BUKA KOMENTAR JIKA DIPAKAI LAGI]
            // try {
            //     $snapRedirectUrl = app(PaymentController::class)->createSnapRedirectUrl($first);
            //     if ($snapRedirectUrl) {
            //         return redirect()->away($snapRedirectUrl);
            //     }
            // } catch (\Throwable $e) {
            //     Log::error('Direct Midtrans Snap redirect failed for ' . $first->order_code . ': ' . $e->getMessage());
            //     return redirect()->route('customer.orders.show', $first->order_code)
            //         ->with('error', 'Gagal membuka halaman pembayaran Midtrans. Klik Lanjutkan Pembayaran untuk mencoba lagi.');
            // }

            return redirect()->route('customer.payment.page', $first->order_code);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal membuat pesanan. Silakan coba lagi.')->withInput();
        }
    }

    public function orderSuccess(string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)
            ->with('items')
            ->firstOrFail();

        // [MIDTRANS - DINONAKTIFKAN SEMENTARA, BUKA KOMENTAR JIKA DIPAKAI LAGI]
        // if ($order->isAwaitingPayment() && $order->midtrans_snap_token) {
        //     app(PaymentController::class)->syncOrderStatus($order);
        //     $order->refresh();
        // }

        if ($order->isAwaitingPayment()) {
            // [MIDTRANS - DINONAKTIFKAN SEMENTARA]
            // if (in_array((string) request('transaction_status'), ['settlement', 'capture', 'pending'], true)) {
            //     return redirect()->route('customer.orders.show', $orderCode)
            //         ->with('success', 'Pembayaran sedang diverifikasi otomatis. Halaman akan terbarui dalam beberapa detik.');
            // }
            return redirect()->route('customer.payment.page', $orderCode);
        }
        if ($order->status === 'cancelled') {
            return redirect()->route('customer.orders.show', $orderCode);
        }

        $splitContext = PaymentController::resolveSplitContext($order);

        return view('customer.order-success', array_merge(['order' => $order], $splitContext));
    }
}
