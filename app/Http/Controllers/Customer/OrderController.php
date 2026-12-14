<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        Order::expireUnpaid();

        $search = trim($request->input('search', ''));
        $recentOrderCodes = session('recent_orders', []);

        if (!empty($search)) {
            $orders = Order::where(function ($q) use ($search) {
                $q->where('order_code', 'LIKE', "%{$search}%")
                  ->orWhere('table_number', 'LIKE', "%{$search}%")
                  ->orWhere('customer_phone', 'LIKE', "%{$search}%")
                  ->orWhere('customer_name', 'LIKE', "%{$search}%");
            })
            ->with('items')
            ->latest()
            ->take(10)
            ->get();
        } elseif (!empty($recentOrderCodes)) {
            $orders = Order::whereIn('order_code', $recentOrderCodes)
                ->with('items')
                ->latest()
                ->get();
        } else {
            $orders = collect();
        }

        return view('customer.orders.index', compact('orders', 'search'));
    }

    public function show(string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)
            ->with('items')
            ->firstOrFail();

        // Remember this order in session for easy navigation
        $recentOrderCodes = session('recent_orders', []);
        if (!in_array($orderCode, $recentOrderCodes)) {
            $recentOrderCodes[] = $orderCode;
            session(['recent_orders' => $recentOrderCodes]);
        }

        $splitContext = PaymentController::resolveSplitContext($order);

        return view('customer.orders.show', array_merge(['order' => $order], $splitContext));
    }

    public function statusApi(string $orderCode)
    {
        Order::expireUnpaid();

        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $stepIndex = match ($order->status) {
            'pending'   => 1,
            'confirmed' => 2,
            'preparing' => 2,
            'served'    => 3,
            'completed' => 4,
            'cancelled' => -1,
            default     => 1,
        };

        return response()->json([
            'order_code'          => $order->order_code,
            'status'              => $order->status,
            'status_label'        => $order->status_label,
            'status_color'        => $order->status_color,
            'step_index'          => $stepIndex,
            'is_paid'             => $order->isPaid(),
            'is_submitted'        => $order->payment_method === 'qris' && $order->isQueued() && !$order->isPaid(),
            'payment_status'      => $order->payment_status,
            'payment_state_label' => $order->payment_state_label,
            'table_number'        => $order->table_number,
            'updated_at'          => $order->updated_at->diffForHumans(),
        ]);
    }
}

