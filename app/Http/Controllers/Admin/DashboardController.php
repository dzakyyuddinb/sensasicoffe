<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        Order::expireUnpaid();

        $today = today();

        if (auth()->user()->isAdmin()) {
            $stats = [
                'orders_today'     => Order::visibleToCashier()->whereDate('queued_at', $today)->count(),
                'revenue_today'    => Order::whereDate('paid_at', $today)->where('payment_status', 'paid')->sum('total_amount'),
                'total_menus'      => Menu::available()->count(),
                'active_cashiers'  => User::where('role', 'kasir')->where('approval_status', 'approved')->where('is_active', true)->count(),
                'pending_cashiers' => User::where('role', 'kasir')->where('approval_status', 'pending')->count(),
            ];

            $pendingCashiers = User::where('role', 'kasir')
                ->where('approval_status', 'pending')
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard-admin', compact('stats', 'pendingCashiers'));
        }

        // Dashboard khusus Kasir
        $stats = [
            'orders_today'   => Order::visibleToCashier()->whereDate('queued_at', $today)->count(),
            'revenue_today'  => Order::whereDate('paid_at', $today)->where('payment_status', 'paid')->sum('total_amount'),
            'pending_orders' => Order::visibleToCashier()->where('status', 'pending')->count(),
            'active_orders'  => Order::visibleToCashier()->whereIn('status', ['confirmed', 'preparing'])->count(),
        ];

        $recentOrders = Order::visibleToCashier()
            ->with('items')
            ->latest('queued_at')
            ->take(10)
            ->get();

        $pendingOrders = Order::visibleToCashier()
            ->with('items')
            ->where('status', 'pending')
            ->latest('queued_at')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingOrders'));
    }

    /**
     * API endpoint for real-time polling (khusus Kasir).
     * Pesanan baru = pesanan yang baru masuk ke kasir (tunai: saat dibuat, QRIS/Transfer: saat lunas).
     */
    public function pollOrders(Request $request)
    {
        Order::expireUnpaid();

        $serverTime = now();
        $since = $request->filled('since')
            ? \Illuminate\Support\Carbon::createFromTimestamp((int) $request->since, config('app.timezone'))
            : null;

        $newOrders = collect();
        if ($since) {
            $newOrders = Order::visibleToCashier()
                ->with('items')
                ->where('queued_at', '>=', $since->copy()->subSeconds(1))
                ->where('status', 'pending')
                ->orderBy('queued_at')
                ->get()
                ->map(fn($order) => [
                    'id'            => $order->id,
                    'order_code'    => $order->order_code,
                    'customer_name' => $order->customer_name,
                    'table_number'  => $order->table_number,
                    'total'         => $order->formatted_total,
                    'payment'       => $order->isPaid() ? 'Lunas' : 'Bayar di kasir',
                    'items_count'   => $order->items->count(),
                    'created_at'    => $order->queued_at->diffForHumans(),
                    'url'           => route('admin.orders.show', $order),
                ]);
        }

        return response()->json([
            'new_orders'    => $newOrders,
            'server_time'   => $serverTime->timestamp,
            'pending_count' => Order::visibleToCashier()->where('status', 'pending')->count(),
        ]);
    }
}
