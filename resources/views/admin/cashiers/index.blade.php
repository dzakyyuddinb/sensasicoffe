@extends('layouts.admin')

@section('title', 'Kelola Akun Kasir')
@section('page-title', 'Akun Kasir')
@section('page-subtitle', 'Approval pendaftaran & pengelolaan kasir')

@section('content')
<div class="card" style="padding:0.75rem 0.85rem;font-size:0.75rem;line-height:1.45;color:var(--text-muted)">
    <i class="fas fa-shield-alt" style="color:var(--primary-light)"></i>
    Password ditentukan langsung oleh kasir saat mendaftar di halaman <strong>Daftar Kasir</strong>. Admin hanya menyetujui, menonaktifkan, atau menghapus akun kasir.
</div>

<!-- 1. Permintaan Menunggu Approval -->
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem">
        <h2 style="font-size:0.9rem;font-weight:700">
            <i class="fas fa-user-clock" style="color:var(--primary-light);margin-right:4px"></i> Menunggu Persetujuan
        </h2>
        <span class="badge badge-yellow">{{ $pendingCashiers->count() }}</span>
    </div>

    @forelse($pendingCashiers as $cashier)
        <div class="order-card-item" style="cursor:default">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <div style="font-weight:700;font-size:0.88rem">{{ $cashier->name }}</div>
                    <div style="font-size:0.74rem;color:var(--text-muted)">{{ $cashier->email }}</div>
                    <div style="font-size:0.68rem;color:var(--text-muted);margin-top:2px">Diajukan {{ $cashier->created_at->diffForHumans() }}</div>
                </div>
                <span class="badge badge-yellow" style="font-size:0.64rem">Pending</span>
            </div>
            <div style="display:flex;gap:6px;margin-top:8px">
                <form action="{{ route('admin.cashiers.approve', $cashier) }}" method="POST" style="flex:1">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm" style="width:100%" onclick="return confirm('Setujui dan aktifkan akun kasir {{ addslashes($cashier->name) }}?')">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                </form>
                <form action="{{ route('admin.cashiers.reject', $cashier) }}" method="POST" style="flex:1">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-danger btn-sm" style="width:100%" onclick="return confirm('Tolak permintaan akun {{ addslashes($cashier->name) }}?')">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div style="text-align:center;padding:1rem;color:var(--text-muted);font-size:0.78rem">
            Tidak ada permintaan akun kasir baru.
        </div>
    @endforelse
</div>

<!-- 2. Daftar Kasir Disetujui -->
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem">
        <h2 style="font-size:0.9rem;font-weight:700">
            <i class="fas fa-users" style="color:var(--primary-light);margin-right:4px"></i> Kasir Terdaftar
        </h2>
        <span class="badge badge-green">{{ $approvedCashiers->count() }}</span>
    </div>

    @forelse($approvedCashiers as $cashier)
        <div class="order-card-item" style="cursor:default">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px">
                <div>
                    <div style="font-weight:700;font-size:0.88rem">{{ $cashier->name }}</div>
                    <div style="font-size:0.74rem;color:var(--text-muted)">{{ $cashier->email }}</div>
                    @if($cashier->approved_at)
                        <div style="font-size:0.68rem;color:var(--text-muted);margin-top:2px">Disetujui {{ $cashier->approved_at->format('d/m/Y H:i') }}</div>
                    @endif
                </div>
                <span class="badge {{ $cashier->is_active ? 'badge-green' : 'badge-red' }}" style="font-size:0.64rem">
                    {{ $cashier->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <div style="display:flex;gap:6px;margin-top:8px">
                <form action="{{ route('admin.cashiers.toggle', $cashier) }}" method="POST" style="flex:1">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-outline btn-sm" style="width:100%">
                        <i class="fas fa-{{ $cashier->is_active ? 'ban' : 'check-circle' }}"></i>
                        {{ $cashier->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
                <form action="{{ route('admin.cashiers.destroy', $cashier) }}" method="POST"
                      onsubmit="return confirm('Hapus permanen akun kasir {{ addslashes($cashier->name) }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div style="text-align:center;padding:1rem;color:var(--text-muted);font-size:0.78rem">
            Belum ada akun kasir yang disetujui.
        </div>
    @endforelse
</div>

<!-- 3. Permintaan Ditolak (jika ada) -->
@if($rejectedCashiers->count() > 0)
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem">
        <h2 style="font-size:0.9rem;font-weight:700">
            <i class="fas fa-user-times" style="color:var(--primary-light);margin-right:4px"></i> Ditolak
        </h2>
        <span class="badge badge-red">{{ $rejectedCashiers->count() }}</span>
    </div>

    @foreach($rejectedCashiers as $cashier)
        <div class="order-card-item" style="cursor:default">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                <div>
                    <div style="font-weight:700;font-size:0.85rem">{{ $cashier->name }}</div>
                    <div style="font-size:0.72rem;color:var(--text-muted)">{{ $cashier->email }}</div>
                </div>
                <div style="display:flex;gap:5px">
                    <form action="{{ route('admin.cashiers.approve', $cashier) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-success btn-sm" title="Setujui">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                    <form action="{{ route('admin.cashiers.destroy', $cashier) }}" method="POST"
                          onsubmit="return confirm('Hapus akun {{ addslashes($cashier->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif
@endsection
