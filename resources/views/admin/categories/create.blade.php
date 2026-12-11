@extends('layouts.admin')

@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-subtitle', isset($category) ? $category->name : 'Formulir kategori menu')

@section('content')
<div class="card" style="padding:1rem">
    <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          method="POST">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        <div class="form-group">
            <label class="form-label">Nama Kategori <span style="color:var(--danger)">*</span></label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $category->name ?? '') }}" required placeholder="Contoh: Kopi Espresso">
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Tipe Kategori <span style="color:var(--danger)">*</span></label>
            @if(auth()->user()->restrictedType())
                @php $lockedType = auth()->user()->restrictedType(); @endphp
                <input type="hidden" name="type" value="{{ $lockedType }}">
                <input type="text" class="form-control" value="{{ $lockedType === 'food' ? 'Makanan' : 'Minuman' }} (Divisi Anda)" readonly style="opacity:0.8;cursor:not-allowed">
            @else
                <select name="type" class="form-control" required>
                    <option value="">Pilih Tipe</option>
                    <option value="food" {{ old('type', $category->type ?? '') === 'food' ? 'selected' : '' }}>Makanan</option>
                    <option value="drink" {{ old('type', $category->type ?? '') === 'drink' ? 'selected' : '' }}>Minuman</option>
                </select>
            @endif
            @error('type') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="description" class="form-control"
                   value="{{ old('description', $category->description ?? '') }}" placeholder="Deskripsi singkat">
        </div>

        <div class="form-group">
            <label class="form-label">Urutan Tampilan</label>
            <input type="number" name="sort_order" class="form-control"
                   value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0">
        </div>

        <div style="margin-bottom:1rem">
            <label style="display:flex;align-items:center;gap:8px;font-size:0.82rem;cursor:pointer">
                <input type="checkbox" name="is_active" value="1" style="accent-color:var(--primary);width:16px;height:16px"
                       {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                <span>Kategori Aktif</span>
            </label>
        </div>

        <div style="display:flex;gap:8px">
            <button type="submit" class="btn btn-primary" style="flex:1">
                <i class="fas fa-save"></i> {{ isset($category) ? 'Update' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
