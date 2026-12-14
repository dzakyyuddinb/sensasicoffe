<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    private function authorizeMenu(Menu $menu): void
    {
        $menu->loadMissing('category');
        if (!auth()->user()->canAccessType($menu->category?->type)) {
            abort(403, 'Anda tidak memiliki akses ke menu divisi lain.');
        }
    }

    public function index(Request $request)
    {
        $restrictedType = auth()->user()->restrictedType();
        $query = Menu::with('category')->latest();

        if ($restrictedType) {
            $query->whereHas('category', fn($q) => $q->where('type', $restrictedType));
        } elseif ($request->filled('type')) {
            $query->whereHas('category', fn($q) => $q->where('type', $request->type));
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menus = $query->paginate(20)->withQueryString();
        $categoriesQuery = Category::active()->orderBy('name');
        if ($restrictedType) {
            $categoriesQuery->where('type', $restrictedType);
        }
        $categories = $categoriesQuery->get();

        return view('admin.menus.index', compact('menus', 'categories'));
    }

    public function create()
    {
        $categoriesQuery = Category::active()->orderBy('type')->orderBy('name');
        if ($restrictedType = auth()->user()->restrictedType()) {
            $categoriesQuery->where('type', $restrictedType);
        }
        $categories = $categoriesQuery->get();
        return view('admin.menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'stock_unit'   => 'required|in:porsi,gelas',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'boolean',
            'is_featured'  => 'boolean',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        if (!auth()->user()->canAccessType($category->type)) {
            abort(403, 'Anda hanya dapat menambahkan menu untuk divisi Anda.');
        }

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_available'] = $request->boolean('is_available', true);
        $validated['is_featured']  = $request->boolean('is_featured', false);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $this->authorizeMenu($menu);

        $categoriesQuery = Category::active()->orderBy('type')->orderBy('name');
        if ($restrictedType = auth()->user()->restrictedType()) {
            $categoriesQuery->where('type', $restrictedType);
        }
        $categories = $categoriesQuery->get();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->authorizeMenu($menu);

        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'stock_unit'   => 'required|in:porsi,gelas',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'boolean',
            'is_featured'  => 'boolean',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        if (!auth()->user()->canAccessType($category->type)) {
            abort(403, 'Anda hanya dapat memindahkan menu ke kategori divisi Anda.');
        }

        $validated['is_available'] = $request->boolean('is_available');
        $validated['is_featured']  = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $this->authorizeMenu($menu);

        $imagePath = $menu->image;

        DB::transaction(function () use ($menu) {
            OrderItem::where('menu_id', $menu->id)->update(['menu_id' => null]);
            $menu->delete();
        });

        if ($imagePath) {
            try {
                Storage::disk('public')->delete($imagePath);
            } catch (\Throwable $e) {
                // Abaikan jika file gambar sudah tidak ada di storage
            }
        }

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function toggleAvailability(Menu $menu)
    {
        $this->authorizeMenu($menu);

        $menu->update(['is_available' => !$menu->is_available]);
        return response()->json([
            'success'      => true,
            'is_available' => $menu->fresh()->is_available,
        ]);
    }

    public function updateStock(Request $request, Menu $menu)
    {
        $this->authorizeMenu($menu);

        $request->validate(['stock' => 'required|integer|min:0']);
        $menu->update(['stock' => $request->stock]);
        return response()->json(['success' => true, 'stock' => $menu->fresh()->stock]);
    }
}
