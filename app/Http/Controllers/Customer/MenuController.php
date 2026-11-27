<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function dashboard()
    {
        $foodCount = Menu::available()->whereHas('category', fn($q) => $q->where('type', 'food'))->count();
        $drinkCount = Menu::available()->whereHas('category', fn($q) => $q->where('type', 'drink'))->count();

        return view('customer.dashboard', compact('foodCount', 'drinkCount'));
    }

    public function index(Request $request, string $type)
    {
        if (!in_array($type, ['food', 'drink'])) {
            abort(404);
        }

        $categories = Category::active()
            ->where('type', $type)
            ->orderBy('sort_order')
            ->with(['menus' => function ($q) {
                $q->available()->orderBy('sort_order');
            }])
            ->get();

        $allMenus = Menu::available()
            ->whereHas('category', fn($q) => $q->where('type', $type)->where('is_active', true))
            ->with('category')
            ->orderBy('sort_order')
            ->get();

        $title = $type === 'food' ? 'Makanan' : 'Minuman';

        return view('customer.menu', compact('categories', 'allMenus', 'type', 'title'));
    }
}
