<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private function authorizeCategory(Category $category): void
    {
        if (!auth()->user()->canAccessType($category->type)) {
            abort(403, 'Anda tidak memiliki akses ke kategori divisi lain.');
        }
    }

    public function index()
    {
        $query = Category::withCount('menus')->orderBy('type')->orderBy('sort_order');
        if ($restrictedType = auth()->user()->restrictedType()) {
            $query->where('type', $restrictedType);
        }
        $categories = $query->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:50',
            'type'        => 'required|in:food,drink',
            'description' => 'nullable|string|max:200',
            'icon'        => 'nullable|string|max:10',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'boolean',
        ]);

        if (!auth()->user()->canAccessType($validated['type'])) {
            abort(403, 'Anda hanya dapat membuat kategori untuk divisi Anda.');
        }

        $validated['slug']      = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        $this->authorizeCategory($category);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeCategory($category);

        $validated = $request->validate([
            'name'        => 'required|string|max:50',
            'type'        => 'required|in:food,drink',
            'description' => 'nullable|string|max:200',
            'icon'        => 'nullable|string|max:10',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'boolean',
        ]);

        if (!auth()->user()->canAccessType($validated['type'])) {
            abort(403, 'Anda tidak dapat memindahkan kategori ke divisi lain.');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $this->authorizeCategory($category);

        if ($category->menus()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki menu.');
        }
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
