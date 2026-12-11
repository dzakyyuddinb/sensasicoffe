@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page-title', 'Kategori')
@section('page-subtitle', auth()->user()->hasAllDivisions() ? 'Kategori makanan & minuman' : 'Kategori divisi ' . auth()->user()->divisionLabel())

@section('page-actions')
<a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah
</a>
@endsection

@section('content')
<div>
    @forelse($categories as $category)
        <div class="card" style="margin-bottom:0.65rem;padding:0.75rem">
            <div style="display:flex;align-items:center;justify-content:space-between">
                <div style="display:flex;align-items:center;gap:10px">
                    <span style="font-size:1.3rem;color:var(--primary-light);width:28px;text-align:center"><i class="fas fa-{{ $category->type === 'food' ? 'utensils' : 'mug-hot' }}"></i></span>
                    <div>
                        <div style="font-weight:700;font-size:0.88rem">{{ $category->name }}</div>
                        <div style="display:flex;align-items:center;gap:6px;margin-top:2px">
                            <span class="badge {{ $category->type === 'food' ? 'badge-yellow' : 'badge-blue' }}" style="font-size:0.65rem">
                                {!! $category->type === 'food' ? '<i class="fas fa-utensils"></i> Makanan' : '<i class="fas fa-mug-hot"></i> Minuman' !!}
                            </span>
                            <span style="font-size:0.7rem;color:var(--text-muted)">{{ $category->menus_count }} menu</span>
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:6px">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline btn-sm" style="padding:4px 8px;font-size:0.75rem">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                          onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" style="padding:4px 8px;font-size:0.75rem">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="text-align:center;padding:2rem 1rem;color:var(--text-muted);font-size:0.85rem">
            Belum ada kategori.
        </div>
    @endforelse
</div>
@endsection
