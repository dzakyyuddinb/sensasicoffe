<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

class ReceiptController extends Controller
{
    /** Struk digital, hanya bisa dibuka lewat token acak dan setelah lunas */
    public function show(string $token)
    {
        $order = Order::where('receipt_token', $token)->with('items')->firstOrFail();

        if (!$order->isPaid()) {
            return redirect()->route('customer.orders.show', $order->order_code)
                ->with('error', 'Struk tersedia setelah pembayaran lunas.');
        }

        return view('customer.receipt', compact('order'));
    }
}
