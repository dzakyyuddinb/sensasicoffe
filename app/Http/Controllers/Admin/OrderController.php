<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /** Pastikan pesanan milik divisi kasir yang sedang login (Makanan / Minuman). */
    private function authorizeDivision(Order $order): void
    {
        $user = Auth::user();

        if (!$user->canAccessType($order->order_type)) {
            $label = $order->order_type === 'drink' ? 'Minuman' : 'Makanan';
            abort(403, "Pesanan ini milik divisi {$label}. Akun Anda tidak berwenang memprosesnya.");
        }
    }

    public function index(Request $request)
    {
        Order::expireUnpaid();

        // Hanya pesanan yang sudah masuk ke kasir & sesuai divisi akun
        $query = Order::visibleToCashier()
            ->forDivision(Auth::user())
            ->with('items', 'confirmedByUser')
            ->latest('queued_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->filled('date')) {
            $query->whereDate('queued_at', $request->date);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q
                ->where('order_code', 'like', "%{$search}%")
                ->orWhere('customer_name', 'like', "%{$search}%")
                ->orWhere('table_number', 'like', "%{$search}%")
            );
        }

        $orders = $query->paginate(20)->withQueryString();
        $statuses = ['pending', 'confirmed', 'preparing', 'served', 'completed', 'cancelled'];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    /**
     * Cari pesanan berdasarkan hasil scan QR code customer atau saran live 3 karakter terakhir,
     * lalu langsung buka detail pesanan (hanya pesanan divisi akun kasir).
     */
    public function lookupByCode(Request $request)
    {
        Order::expireUnpaid();

        $user = Auth::user();
        $scoped = fn() => Order::visibleToCashier()->forDivision($user);

        // Mode saran live di bawah kamera: tampilkan pesanan terbaru yang butuh konfirmasi (pending)
        if ($request->boolean('suggest')) {
            $q = strtoupper(trim((string) $request->query('q', '')));

            $query = $scoped()
                ->where('status', 'pending')
                ->with('items')
                ->latest('queued_at');

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->whereRaw('UPPER(order_code) LIKE ?', ['%' . $q])
                        ->orWhereRaw('UPPER(order_code) LIKE ?', ['%' . $q . '%']);
                });
            }

            $orders = $query->take(8)->get()->map(fn($order) => [
                'id'            => $order->id,
                'order_code'    => $order->order_code,
                'customer_name' => $order->customer_name,
                'table_label'   => $order->table_label,
                'total'         => $order->formatted_total,
                'payment_label' => $order->payment_state_label,
                'is_paid'       => $order->isPaid(),
                'created_at'    => ($order->queued_at ?? $order->created_at)->diffForHumans(),
                'redirect_url'  => route('admin.orders.show', $order),
            ]);

            return response()->json(['orders' => $orders]);
        }

        $raw = trim((string) $request->query('code', ''));
        if (preg_match('/(ORD-[A-Z0-9-]+)/i', $raw, $m)) {
            $code = strtoupper($m[1]);
        } else {
            $code = strtoupper($raw);
        }

        $order = null;
        $otherDivision = false;

        if ($code !== '') {
            $order = $scoped()->whereRaw('UPPER(order_code) = ?', [$code])->first();

            // Jika kasir ketik 3+ karakter terakhir nomor pesanan, cocokkan dengan pesanan terbaru
            if (!$order && strlen($code) >= 3) {
                $order = $scoped()
                    ->where('status', 'pending')
                    ->whereRaw('UPPER(order_code) LIKE ?', ['%' . $code])
                    ->latest('queued_at')
                    ->first()
                    ?? $scoped()
                        ->whereRaw('UPPER(order_code) LIKE ?', ['%' . $code])
                        ->latest('queued_at')
                        ->first();
            }

            // Pesanan ada tetapi milik divisi lain
            if (!$order) {
                $other = Order::visibleToCashier()->whereRaw('UPPER(order_code) = ?', [$code])->first();
                $otherDivision = $other && !$user->canAccessType($other->order_type);
                if ($otherDivision) {
                    $otherLabel = $other->order_type === 'drink' ? 'Minuman' : 'Makanan';
                }
            }
        }

        if (!$order) {
            $msg = $otherDivision
                ? 'Pesanan "' . $code . '" milik divisi ' . ($otherLabel ?? 'lain') . ', bukan divisi Anda.'
                : 'Pesanan "' . ($code ?: '-') . '" tidak ditemukan atau belum masuk antrean.';

            if ($request->expectsJson()) {
                return response()->json([
                    'found'   => false,
                    'message' => $msg,
                ], 404);
            }
            return redirect()->route('admin.orders.index')->with('error', $msg);
        }

        $url = route('admin.orders.show', $order);
        if ($request->expectsJson()) {
            return response()->json([
                'found'        => true,
                'order_code'   => $order->order_code,
                'redirect_url' => $url,
            ]);
        }

        return redirect($url);
    }

    public function show(Order $order)
    {
        abort_unless($order->isQueued(), 404);
        $this->authorizeDivision($order);
        $order->load('items.menu', 'confirmedByUser');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($order->isQueued(), 404);
        $this->authorizeDivision($order);
        $request->validate([
            'status' => 'required|in:confirmed,preparing,served,completed,cancelled',
        ]);

        if ($order->isCancelled()) {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diubah lagi.');
        }

        $target = $request->status;
        $data = ['status' => $target];

        // Isi timestamp tahap yang dilewati jika kasir langsung lompat status
        if (in_array($target, ['confirmed', 'preparing', 'served', 'completed'], true)) {
            if (!$order->confirmed_at) {
                $data['confirmed_at'] = now();
                $data['confirmed_by'] = Auth::id();
            }
            if ($order->payment_method === 'cash' && $order->payment_status === 'unpaid') {
                $data['payment_status'] = 'pending';
            }
        }

        if (in_array($target, ['served', 'completed'], true) && !$order->served_at) {
            $data['served_at'] = now();
        }

        $order->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status pesanan diperbarui',
                'status'  => $order->fresh()->status_label,
            ]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Kasir memastikan pembayaran diterima:
     * - Tunai: uang diterima di kasir
     * - QRIS statis GoPay Merchant: dana sudah masuk di aplikasi GoPay Merchant
     */
    public function markCashPaid(Order $order)
    {
        $this->authorizeDivision($order);

        if (!in_array($order->payment_method, ['cash', 'qris'], true)) {
            return back()->with('error', 'Metode pembayaran pesanan ini tidak bisa dikonfirmasi manual.');
        }

        if ($order->isPaid()) {
            return back()->with('error', 'Pesanan ini sudah lunas.');
        }
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan sudah dibatalkan.');
        }

        // Status pesanan tidak diubah (tetap diproses seperti biasa); hanya pembayaran yang dilunasi.
        $order->markPaidByCashier(Auth::id());

        $msg = $order->payment_method === 'qris'
            ? 'Pembayaran QRIS dikonfirmasi lunas. Struk sudah bisa dilihat pelanggan.'
            : 'Pembayaran tunai diterima. Struk sudah bisa dilihat pelanggan.';

        return back()->with('success', $msg);
    }
}
