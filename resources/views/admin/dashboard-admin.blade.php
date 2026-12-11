@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', auth()->user()->isSuperAdmin() ? 'Dashboard Super Admin' : 'Dashboard Admin ' . auth()->user()->divisionLabel())
@section('page-subtitle', 'Hai, ' . auth()->user()->name . ' • ' . (auth()->user()->isSuperAdmin() ? 'Semua Divisi' : 'Divisi ' . auth()->user()->divisionLabel()))

@section('content')
<!-- Statistik Read-Only -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-receipt"></i></div>
        <div>
            <div class="stat-value">{{ $stats['orders_today'] }}</div>
            <div class="stat-label">Pesanan Hari Ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-wallet"></i></div>
        <div>
            <div class="stat-value" style="font-size:0.95rem">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Hari Ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-utensils"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_menus'] }}</div>
            <div class="stat-label">Menu Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-user-check"></i></div>
        <div>
            <div class="stat-value">{{ $stats['active_cashiers'] }}</div>
            <div class="stat-label">Kasir Aktif</div>
        </div>
    </div>
</div>

<!-- Shortcut Pengelolaan Admin -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;margin-bottom:0.85rem">
    <a href="{{ route('admin.menus.index') }}" class="card" style="margin-bottom:0;padding:0.75rem 0.85rem;text-decoration:none;color:inherit;display:flex;align-items:center;gap:8px">
        <i class="fas fa-utensils" style="font-size:1.1rem;color:var(--primary-light)"></i>
        <div>
            <div style="font-weight:700;font-size:0.82rem">Kelola Menu</div>
            <div style="font-size:0.68rem;color:var(--text-muted)">Tambah, edit, stok</div>
        </div>
    </a>
    <a href="{{ route('admin.categories.index') }}" class="card" style="margin-bottom:0;padding:0.75rem 0.85rem;text-decoration:none;color:inherit;display:flex;align-items:center;gap:8px">
        <i class="fas fa-tags" style="font-size:1.1rem;color:var(--primary-light)"></i>
        <div>
            <div style="font-weight:700;font-size:0.82rem">Kategori</div>
            <div style="font-size:0.68rem;color:var(--text-muted)">{{ auth()->user()->hasAllDivisions() ? 'Makanan & Minuman' : 'Divisi ' . auth()->user()->divisionLabel() }}</div>
        </div>
    </a>
    <a href="{{ route('admin.settings') }}" class="card" style="margin-bottom:0;padding:0.75rem 0.85rem;text-decoration:none;color:inherit;display:flex;align-items:center;gap:8px">
        <i class="fas fa-qrcode" style="font-size:1.1rem;color:var(--primary-light)"></i>
        <div>
            <div style="font-weight:700;font-size:0.82rem">{{ auth()->user()->isSuperAdmin() ? 'QRIS & PPN' : 'QRIS GoPay' }}</div>
            @php
                $qrisReady = auth()->user()->isSuperAdmin()
                    ? (\App\Models\Setting::hasQris('food') && \App\Models\Setting::hasQris('drink'))
                    : \App\Models\Setting::hasQris(auth()->user()->restrictedType() ?? 'food');
            @endphp
            <div style="font-size:0.68rem;color:var(--text-muted)">{{ $qrisReady ? 'QRIS siap dipakai' : 'Unggah QRIS statis' }}</div>
        </div>
    </a>
    @if(auth()->user()->isSuperAdmin())
        <a href="{{ route('admin.tables') }}" class="card" style="margin-bottom:0;padding:0.75rem 0.85rem;text-decoration:none;color:inherit;display:flex;align-items:center;gap:8px">
            <i class="fas fa-table" style="font-size:1.1rem;color:var(--primary-light)"></i>
            <div>
                <div style="font-weight:700;font-size:0.82rem">QR Meja</div>
                <div style="font-size:0.68rem;color:var(--text-muted)">{{ \App\Models\Setting::tableCount() }} meja</div>
            </div>
        </a>
    @else
        <a href="{{ route('admin.cashiers.index') }}" class="card" style="margin-bottom:0;padding:0.75rem 0.85rem;text-decoration:none;color:inherit;display:flex;align-items:center;gap:8px">
            <i class="fas fa-users-cog" style="font-size:1.1rem;color:var(--primary-light)"></i>
            <div>
                <div style="font-weight:700;font-size:0.82rem">Kelola Kasir</div>
                <div style="font-size:0.68rem;color:var(--text-muted)">Divisi {{ auth()->user()->divisionLabel() }}</div>
            </div>
        </a>
    @endif
</div>

<!-- Permintaan Akun Menunggu Approval -->
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem">
        <h2 style="font-size:0.92rem;font-weight:700">
            <i class="fas fa-user-clock" style="color:var(--primary-light);margin-right:5px"></i>
            {{ auth()->user()->isSuperAdmin() ? 'Permintaan Akun (Admin & Kasir)' : 'Permintaan Akun Kasir' }}
        </h2>
        <a href="{{ route('admin.cashiers.index') }}" style="color:var(--primary-light);font-size:0.75rem;text-decoration:none;font-weight:700">
            {{ auth()->user()->isSuperAdmin() ? 'Kelola Akun' : 'Kelola Kasir' }} <i class="fas fa-arrow-right" style="font-size:0.65rem"></i>
        </a>
    </div>

    @forelse($pendingCashiers as $cashier)
        <div class="order-card-item" style="cursor:default">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px">
                <div>
                    <div style="font-weight:700;font-size:0.88rem">{{ $cashier->name }}</div>
                    <div style="font-size:0.74rem;color:var(--text-muted)">{{ $cashier->email }}</div>
                    <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:4px">
                        <span class="badge {{ $cashier->role === 'admin' ? 'badge-purple' : 'badge-blue' }}" style="font-size:0.62rem">
                            {{ $cashier->panel_label }}
                        </span>
                        <span style="font-size:0.68rem;color:var(--text-muted)">Daftar {{ $cashier->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                <span class="badge badge-yellow" style="font-size:0.65rem">Menunggu</span>
            </div>
            <div style="display:flex;gap:6px;margin-top:8px">
                <form action="{{ route('admin.cashiers.approve', $cashier) }}" method="POST" style="flex:1">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm" style="width:100%" onclick="return confirm('Setujui akun {{ addslashes($cashier->panel_label) }} {{ addslashes($cashier->name) }}?')">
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
        <div style="text-align:center;padding:1.25rem 0.75rem;color:var(--text-muted);font-size:0.8rem">
            <i class="fas fa-check-circle" style="font-size:1.5rem;color:var(--success);display:block;margin-bottom:4px"></i>
            Tidak ada permintaan akun yang menunggu persetujuan.
        </div>
    @endforelse
</div>
@endsection
