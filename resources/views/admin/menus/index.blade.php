@extends('layouts.admin')

@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu')
@section('page-subtitle', auth()->user()->hasAllDivisions() ? 'Daftar menu makanan & minuman' : 'Daftar menu divisi ' . auth()->user()->divisionLabel())

@section('page-actions')
<a href="{{ route('admin.menus.create') }}" class="btn btn-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah
</a>
@endsection

@section('content')
<!-- Filter bar -->
<div class="card" style="margin-bottom:0.85rem;padding:0.75rem">
    <form action="{{ route('admin.menus.index') }}" method="GET" style="display:flex;gap:6px">
        <input type="text" name="search" class="form-control" style="flex:1;font-size:0.8rem"
               value="{{ request('search') }}" placeholder="Cari menu...">
        @if(auth()->user()->hasAllDivisions())
            <select name="type" class="form-control" style="width:110px;font-size:0.78rem">
                <option value="">Semua</option>
                <option value="food" {{ request('type') === 'food' ? 'selected' : '' }}>Makanan</option>
                <option value="drink" {{ request('type') === 'drink' ? 'selected' : '' }}>Minuman</option>
            </select>
        @endif
        <button type="submit" class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button>
    </form>
</div>

<!-- Menu items list -->
<div>
    @forelse($menus as $menu)
        <div class="card" style="margin-bottom:0.65rem;padding:0.75rem">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="width:48px;height:48px;border-radius:10px;background:var(--card2);overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:var(--text-muted)">
                    @if($menu->image)
                        <img src="{{ $menu->image_url }}" alt="" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <i class="fas fa-{{ $menu->category->type === 'food' ? 'utensils' : 'mug-hot' }}"></i>
                    @endif
                </div>

                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:5px">
                        <span style="font-weight:700;font-size:0.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $menu->name }}</span>
                        @if($menu->is_featured)
                            <i class="fas fa-star" style="font-size:0.65rem;color:#f59e0b;flex-shrink:0"></i>
                        @endif
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;margin-top:2px;flex-wrap:wrap">
                        <span style="font-size:0.7rem;color:var(--text-muted)">
                            <i class="fas fa-tag" style="font-size:0.65rem"></i> {{ $menu->category->name }}
                        </span>
                        <span style="font-size:0.7rem;color:var(--text-muted)">&bull;</span>
                        <strong style="color:var(--primary-light);font-size:0.8rem">{{ $menu->formatted_price }}</strong>
                        <span style="font-size:0.7rem;color:var(--text-muted)">&bull;</span>
                        <span style="font-size:0.7rem;color:{{ $menu->stock <= 0 ? '#ef4444' : ($menu->stock <= 5 ? '#f59e0b' : 'var(--text-muted)') }}">
                            <i class="fas fa-box" style="font-size:0.6rem"></i>
                            {{ $menu->stock }} {{ $menu->stock_unit_label }}
                        </span>
                    </div>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.04)">
                <button class="toggle-avail" data-id="{{ $menu->id }}"
                        style="background:{{ $menu->is_available ? 'rgba(34,197,94,0.15)' : 'rgba(239,68,68,0.1)' }};border:1px solid {{ $menu->is_available ? 'rgba(34,197,94,0.3)' : 'rgba(239,68,68,0.3)' }};color:{{ $menu->is_available ? '#22c55e' : '#ef4444' }};border-radius:50px;padding:3px 10px;cursor:pointer;font-size:0.72rem;font-weight:700;font-family:inherit;display:flex;align-items:center;gap:5px">
                    <i class="fas fa-{{ $menu->is_available ? 'check-circle' : 'times-circle' }}"></i>
                    {{ $menu->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                </button>

                <div style="display:flex;gap:6px">
                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-outline btn-sm" style="padding:4px 8px;font-size:0.75rem">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                          onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}?')">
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
            <i class="fas fa-utensils" style="font-size:2rem;opacity:0.3;display:block;margin-bottom:0.5rem"></i>
            Belum ada menu ditemukan.
        </div>
    @endforelse

    @if($menus->hasPages())
        <div style="margin-top:0.75rem">
            {{ $menus->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-avail').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            fetch(`/admin/menus/${id}/toggle`, {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    if (data.is_available) {
                        this.innerHTML = '<i class="fas fa-check-circle"></i> Tersedia';
                        this.style.background = 'rgba(34,197,94,0.15)';
                        this.style.border = '1px solid rgba(34,197,94,0.3)';
                        this.style.color = '#22c55e';
                    } else {
                        this.innerHTML = '<i class="fas fa-times-circle"></i> Tidak Tersedia';
                        this.style.background = 'rgba(239,68,68,0.1)';
                        this.style.border = '1px solid rgba(239,68,68,0.3)';
                        this.style.color = '#ef4444';
                    }
                }
            });
        });
    });
</script>
@endpush
