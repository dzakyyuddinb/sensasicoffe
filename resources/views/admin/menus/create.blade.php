@extends('layouts.admin')

@section('title', isset($menu) ? 'Edit Menu' : 'Tambah Menu')
@section('page-title', isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru')
@section('page-subtitle', isset($menu) ? $menu->name : 'Isi formulir menu')

@section('content')
<div class="card" style="padding:1rem">
    <form action="{{ isset($menu) ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($menu)) @method('PUT') @endif

        <div class="form-group">
            <label class="form-label">Nama Menu <span style="color:var(--danger)">*</span></label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $menu->name ?? '') }}" required placeholder="Contoh: Kopi Susu Aren">
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Kategori <span style="color:var(--danger)">*</span></label>
            <select name="category_id" class="form-control" required id="category-select">
                <option value="">Pilih Kategori</option>
                @foreach($categories->groupBy('type') as $type => $cats)
                    <optgroup label="{{ $type === 'food' ? 'Makanan' : 'Minuman' }}">
                        @foreach($cats as $cat)
                            <option value="{{ $cat->id }}"
                                    data-type="{{ $cat->type }}"
                                    {{ old('category_id', $menu->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Harga (Rp) <span style="color:var(--danger)">*</span></label>
            <input type="number" name="price" class="form-control"
                   value="{{ old('price', $menu->price ?? '') }}" required min="0" step="500" placeholder="25000">
            @error('price') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        {{-- Stock fields --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:0.85rem">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Stok <span style="color:var(--danger)">*</span></label>
                <input type="number" name="stock" class="form-control"
                       value="{{ old('stock', $menu->stock ?? 0) }}" required min="0" placeholder="0">
                @error('stock') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Satuan <span style="color:var(--danger)">*</span></label>
                @php $defaultUnit = auth()->user()->restrictedType() === 'drink' ? 'gelas' : 'porsi'; @endphp
                <select name="stock_unit" class="form-control" id="stock-unit-select">
                    <option value="porsi" {{ old('stock_unit', $menu->stock_unit ?? $defaultUnit) === 'porsi' ? 'selected' : '' }}>Porsi</option>
                    <option value="gelas" {{ old('stock_unit', $menu->stock_unit ?? $defaultUnit) === 'gelas' ? 'selected' : '' }}>Gelas</option>
                </select>
                @error('stock_unit') <div class="form-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="2"
                      placeholder="Deskripsi singkat rasa / bahan...">{{ old('description', $menu->description ?? '') }}</textarea>
            @error('description') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Foto Menu</label>
            @if(isset($menu) && $menu->image)
                <div style="margin-bottom:6px">
                    <img src="{{ $menu->image_url }}" alt="" style="width:80px;height:60px;object-fit:cover;border-radius:8px">
                </div>
            @endif
            <input type="file" name="image" class="form-control" accept="image/*" id="image-input" style="padding:6px">
            <div class="form-hint">Maksimal 2MB (JPG, PNG, WebP)</div>
            <img id="image-preview" src="" alt="" style="display:none;width:80px;height:60px;object-fit:cover;border-radius:8px;margin-top:6px">
            @error('image') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:1rem">
            <label style="display:flex;align-items:center;gap:8px;font-size:0.82rem;cursor:pointer">
                <input type="checkbox" name="is_available" value="1" style="accent-color:var(--primary);width:16px;height:16px"
                       {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}>
                <span>Tersedia untuk dipesan</span>
            </label>

            <label style="display:flex;align-items:center;gap:8px;font-size:0.82rem;cursor:pointer">
                <input type="checkbox" name="is_featured" value="1" style="accent-color:var(--primary);width:16px;height:16px"
                       {{ old('is_featured', $menu->is_featured ?? false) ? 'checked' : '' }}>
                <span><i class="fas fa-star" style="color:#f59e0b;font-size:0.75rem"></i> Tampilkan sebagai Menu Favorit</span>
            </label>
        </div>

        <div style="display:flex;gap:8px">
            <button type="submit" class="btn btn-primary" style="flex:1">
                <i class="fas fa-save"></i> {{ isset($menu) ? 'Update' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('image-input')?.addEventListener('change', function() {
        const preview = document.getElementById('image-preview');
        const file = this.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    // Auto-set stock unit based on category type
    const categorySelect = document.getElementById('category-select');
    const stockUnitSelect = document.getElementById('stock-unit-select');

    categorySelect?.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const type = selected?.getAttribute('data-type');
        if (type === 'drink') {
            stockUnitSelect.value = 'gelas';
        } else if (type === 'food') {
            stockUnitSelect.value = 'porsi';
        }
    });
</script>
@endpush
