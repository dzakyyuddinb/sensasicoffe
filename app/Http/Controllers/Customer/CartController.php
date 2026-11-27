<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    private const SESSION_KEY = 'cart';

    public function index()
    {
        $cart = $this->getCart();
        if (!empty($cart['items'])) {
            $this->updateCart($cart); // hitung ulang (mis. pengaturan PPN berubah)
            $cart = $this->getCart();
        }
        $cart['total'] = $cart['total'] ?? 0;
        return view('customer.cart', compact('cart'));
    }

    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1|max:99',
            'notes' => 'nullable|string|max:200',
        ]);

        $menu = Menu::available()->findOrFail($request->menu_id);
        $cart = $this->getCart();

        $key = $menu->id;
        $newQty = ($cart['items'][$key]['quantity'] ?? 0) + $request->quantity;
        if ($menu->stock < $newQty) {
            $msg = $menu->stock <= 0
                ? $menu->name . ' stok habis'
                : 'Stok ' . $menu->name . ' hanya tersisa ' . $menu->stock . ' ' . $menu->stock_unit_label;
            return response()->json(['success' => false, 'message' => $msg], 422);
        }

        if (isset($cart['items'][$key])) {
            $cart['items'][$key]['quantity'] += $request->quantity;
            $cart['items'][$key]['subtotal'] = $cart['items'][$key]['quantity'] * $menu->price;
        } else {
            $cart['items'][$key] = [
                'menu_id'  => $menu->id,
                'name'     => $menu->name,
                'price'    => (float) $menu->price,
                'image'    => $menu->image_url,
                'quantity' => $request->quantity,
                'subtotal' => (float) $menu->price * $request->quantity,
                'notes'    => $request->notes ?? '',
            ];
        }

        $this->updateCart($cart);

        return response()->json([
            'success' => true,
            'message' => $menu->name . ' ditambahkan ke keranjang',
            'cart_count' => $this->getCartCount($cart),
            'cart_total' => $this->getCartTotal($cart),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'menu_id'  => 'required|integer',
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $cart = $this->getCart();
        $key = $request->menu_id;

        if ($request->quantity <= 0) {
            unset($cart['items'][$key]);
        } elseif (isset($cart['items'][$key])) {
            $menu = Menu::find($key);
            if (!$menu || $menu->stock < $request->quantity) {
                $left = $menu?->stock ?? 0;
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tersisa ' . $left . ' ' . ($menu?->stock_unit_label ?? ''),
                    'cart_count' => $this->getCartCount($cart),
                    'cart_total' => $this->getCartTotal($cart),
                ], 422);
            }
            $cart['items'][$key]['quantity'] = $request->quantity;
            $cart['items'][$key]['subtotal'] = $cart['items'][$key]['price'] * $request->quantity;
        }

        $this->updateCart($cart);

        return response()->json([
            'success' => true,
            'cart_count' => $this->getCartCount($cart),
            'cart_total' => $this->getCartTotal($cart),
            'item_subtotal' => isset($cart['items'][$key])
                ? 'Rp ' . number_format($cart['items'][$key]['subtotal'], 0, ',', '.')
                : null,
        ]);
    }

    public function remove(Request $request): JsonResponse
    {
        $request->validate(['menu_id' => 'required|integer']);
        $cart = $this->getCart();
        unset($cart['items'][$request->menu_id]);
        $this->updateCart($cart);

        return response()->json([
            'success' => true,
            'cart_count' => $this->getCartCount($cart),
            'cart_total' => $this->getCartTotal($cart),
        ]);
    }

    public function clear(): JsonResponse
    {
        session()->forget(self::SESSION_KEY);
        return response()->json(['success' => true]);
    }

    public function count(): JsonResponse
    {
        $cart = $this->getCart();
        return response()->json([
            'count' => $this->getCartCount($cart),
            'total' => $this->getCartTotal($cart),
        ]);
    }

    // -------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------
    private function getCart(): array
    {
        return session(self::SESSION_KEY, ['items' => []]);
    }

    private function updateCart(array $cart): void
    {
        // Recalculate totals
        $cart['subtotal']    = array_sum(array_column($cart['items'], 'subtotal'));
        $tax = Setting::calcTax((float) $cart['subtotal']);
        $cart['tax']         = $tax['amount'];
        $cart['tax_waived']  = $tax['waived'];
        $cart['tax_rate']    = $tax['rate'];
        $cart['tax_enabled'] = $tax['enabled'];
        $cart['total']       = $cart['subtotal'] + $cart['tax'];
        $cart['item_count']  = array_sum(array_column($cart['items'], 'quantity'));

        session([self::SESSION_KEY => $cart]);
    }

    private function getCartCount(array $cart): int
    {
        return array_sum(array_column($cart['items'] ?? [], 'quantity'));
    }

    private function getCartTotal(array $cart): string
    {
        return 'Rp ' . number_format($cart['total'] ?? 0, 0, ',', '.');
    }
}
