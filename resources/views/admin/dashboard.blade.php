@extends('layouts.admin')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard Kasir')
@section('page-subtitle', 'Hai, ' . auth()->user()->name)

@section('content')
<!-- Pencarian Cepat Pesanan / Scan QR -->
<form action="{{ route('admin.orders.index') }}" method="GET" class="card" style="padding:0.65rem;display:flex;gap:6px;align-items:center">
    <div style="position:relative;flex:1">
        <i class="fas fa-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.8rem"></i>
        <input type="text" name="search" class="form-control" style="padding-left:30px;font-size:0.82rem"
               placeholder="Cari kode (ORD-...), nama, meja...">
    </div>
    <button type="submit" class="btn btn-primary btn-sm" style="padding:8px 11px">Cari</button>
    <button type="button" class="btn btn-outline btn-sm" style="padding:8px 10px;white-space:nowrap" onclick="openQrScanner()" title="Scan QR Pesanan Customer">
        <i class="fas fa-qrcode"></i> Scan QR
    </button>
</form>

<!-- Stats 2x2 Grid -->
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
            <div class="stat-label">Pendapatan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ $stats['pending_orders'] }}</div>
            <div class="stat-label">Perlu Konfirmasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-fire"></i></div>
        <div>
            <div class="stat-value">{{ $stats['active_orders'] }}</div>
            <div class="stat-label">Sedang Diproses</div>
        </div>
    </div>
</div>

<!-- Pending Orders Section -->
<div class="card" style="margin-bottom:0.85rem">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem">
        <h2 style="font-size:0.92rem;font-weight:700"><i class="fas fa-bell" style="color:var(--primary-light);margin-right:5px"></i> Perlu Dikonfirmasi</h2>
        <span class="badge badge-red">{{ $pendingOrders->count() }} Menunggu</span>
    </div>

    @forelse($pendingOrders as $order)
        <a href="{{ route('admin.orders.show', $order) }}" class="order-card-item">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
                <span style="font-weight:800;font-size:0.82rem;color:var(--primary-light)">{{ $order->order_code }}</span>
                <span style="font-size:0.7rem;color:var(--text-muted)">{{ ($order->queued_at ?? $order->created_at)->diffForHumans() }}</span>
            </div>
            <div style="font-weight:700;font-size:0.88rem">{{ $order->customer_name }} &bull; <span style="color:var(--primary-light)">{{ $order->table_label }}</span></div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px">
                <div style="display:flex;align-items:center;gap:6px">
                    <span style="font-weight:800;font-size:0.92rem;color:var(--primary-light)">{{ $order->formatted_total }}</span>
                    <span class="badge {{ $order->isPaid() ? 'badge-green' : 'badge-yellow' }}" style="font-size:0.62rem">
                        {{ $order->isPaid() ? $order->payment_method_label . ' Lunas' : 'Tunai (Belum Bayar)' }}
                    </span>
                </div>
                <span class="badge badge-yellow" style="font-size:0.68rem"><i class="fas fa-arrow-right" style="font-size:0.6rem"></i> Buka</span>
            </div>
        </a>
    @empty
        <div style="text-align:center;padding:1.5rem 1rem;color:var(--text-muted);font-size:0.82rem">
            <i class="fas fa-check-circle" style="font-size:1.8rem;color:var(--success);margin-bottom:4px;display:block"></i>
            Semua pesanan sudah dikonfirmasi
        </div>
    @endforelse
</div>

<!-- Recent Orders Section -->
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem">
        <h2 style="font-size:0.92rem;font-weight:700"><i class="fas fa-clipboard-list" style="color:var(--primary-light);margin-right:5px"></i> Pesanan Terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" style="color:var(--primary-light);font-size:0.75rem;text-decoration:none;font-weight:700">Lihat Semua <i class="fas fa-arrow-right" style="font-size:0.65rem"></i></a>
    </div>

    @forelse($recentOrders as $order)
        <a href="{{ route('admin.orders.show', $order) }}" class="order-card-item">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
                <span style="font-weight:800;font-size:0.82rem;color:var(--primary-light)">{{ $order->order_code }}</span>
                <span class="badge badge-{{ $order->status_color }}" style="font-size:0.65rem">{{ $order->status_label }}</span>
            </div>
            <div style="font-size:0.82rem;font-weight:600">{{ $order->customer_name }} &bull; {{ $order->table_label }}</div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:4px">
                <span style="font-size:0.74rem;color:var(--text-muted)">{{ $order->items->count() }} item &bull; {{ $order->payment_method_label }} ({{ $order->isPaid() ? 'Lunas' : 'Belum Bayar' }})</span>
                <span style="font-weight:800;font-size:0.88rem">{{ $order->formatted_total }}</span>
            </div>
        </a>
    @empty
        <div style="text-align:center;padding:1.5rem;color:var(--text-muted);font-size:0.82rem">
            Belum ada pesanan hari ini
        </div>
    @endforelse
</div>
@endsection
