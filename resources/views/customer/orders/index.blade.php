@extends('layouts.customer')

@section('title', 'Status Pesanan Saya - Sensasi Coffe')

@push('styles')
<style>
    .orders-page {
        width: 100%;
        padding: 1rem 0.85rem;
    }

    .orders-header {
        margin-bottom: 1rem;
    }
    .orders-title {
        font-size: 1.35rem;
        font-weight: 800;
        margin-bottom: 2px;
    }
    .orders-subtitle {
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    /* Search Box */
    .search-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 0.85rem;
        margin-bottom: 1rem;
    }
    .search-card form {
        display: flex;
        gap: 6px;
    }
    .search-input-wrap {
        position: relative;
        flex: 1;
    }
    .search-input-wrap i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 0.8rem;
    }
    .search-input-wrap input {
        width: 100%;
        background: var(--bg-card2);
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 8px 10px 8px 30px;
        color: var(--text);
        font-family: inherit;
        font-size: 0.82rem;
    }
    .search-input-wrap input:focus {
        outline: none;
        border-color: var(--primary);
    }

    /* Order Card */
    .order-item-card {
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem;
        margin-bottom: 0.85rem;
        transition: border-color 0.2s;
    }
    .order-item-card:hover {
        border-color: rgba(92,13,12, 0.4);
    }

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }
    .order-code {
        font-weight: 800;
        font-size: 0.9rem;
        color:var(--primary-light);
        letter-spacing: 0.5px;
    }
    .order-time {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    .order-table-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.8rem;
    }
    .table-badge {
        background: rgba(92,13,12, 0.15);
        color:var(--primary-light);
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
    }

    .order-preview-items {
        background: var(--bg-card2);
        border-radius: var(--radius-sm);
        padding: 8px 10px;
        margin-bottom: 10px;
        font-size: 0.78rem;
        color: var(--text-muted);
    }
    .order-preview-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2px;
    }
    .order-preview-item:last-child {
        margin-bottom: 0;
    }

    .order-footer-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
        padding-top: 8px;
    }
    .order-total-amount {
        font-weight: 800;
        font-size: 0.95rem;
        color:var(--primary-light);
    }

    .track-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--primary);
        color:#fff;
        font-size: 0.76rem;
        font-weight: 800;
        padding: 6px 12px;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .track-btn:hover {
        background: var(--primary-dark);
    }

    /* Badges — solid high-contrast colors */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 800;
        box-shadow: 0 2px 6px rgba(0,0,0,0.22);
    }
    .badge-yellow { background: #FACC15; color: #1C1917; border: 1px solid #CA8A04; }
    .badge-blue   { background: #2563EB; color: #FFFFFF; border: 1px solid #1D4ED8; }
    .badge-orange { background: #7C3AED; color: #FFFFFF; border: 1px solid #6D28D9; }
    .badge-purple { background: #7C3AED; color: #FFFFFF; border: 1px solid #6D28D9; }
    .badge-green  { background: #15803D; color: #FFFFFF; border: 1px solid #166534; }
    .badge-red    { background: #7F1D1D; color: #FFFFFF; border: 1px solid #FCA5A5; }
    .badge-gray   { background: #334155; color: #FFFFFF; border: 1px solid #475569; }
</style>
@endpush

@section('content')
<div class="orders-page">
    <div class="orders-header">
        <h1 class="orders-title"><i class="fas fa-clipboard-list"></i> Status Pesanan</h1>
        <p class="orders-subtitle">Pantau progres hidangan Anda secara real-time</p>
    </div>

    <!-- Search box to lookup by Order Code or Table Number -->
    <div class="search-card">
        <form action="{{ route('customer.orders.index') }}" method="GET">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Cari kode (ORD-...) atau no. meja...">
            </div>
            <button type="submit" class="btn btn-primary" style="padding:8px 14px;font-size:0.8rem">
                Lacak
            </button>
        </form>
    </div>

    @if(!empty($search))
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;font-size:0.8rem">
            <span>Hasil pencarian: "<strong>{{ $search }}</strong>"</span>
            <a href="{{ route('customer.orders.index') }}" style="color:var(--primary-light);text-decoration:none">Reset</a>
        </div>
    @endif

    <!-- Orders List -->
    @forelse($orders as $order)
        <div class="order-item-card">
            <div class="order-top">
                <div>
                    <span class="order-code">{{ $order->order_code }}</span> <span style="font-size:0.65rem;color:var(--text-muted)"><i class="fas fa-{{ $order->order_type === 'drink' ? 'mug-hot' : 'utensils' }}"></i> {{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}</span>
                    <div style="font-weight:700;font-size:0.88rem;margin-top:1px">{{ $order->customer_name }}</div>
                </div>
                <div style="text-align:right">
                    <span class="badge badge-{{ $order->status_color }}">
                        {{ $order->status_label }}
                    </span>
                    <div class="order-time" style="margin-top:2px">{{ $order->created_at->diffForHumans() }}</div>
                </div>
            </div>

            <div class="order-table-row">
                <span class="table-badge"><i class="fas fa-chair"></i> {{ $order->table_label }}</span>
                <span>&bull;</span>
                <span style="color:var(--text-muted)">{{ $order->payment_method_label }}</span>
                <span>&bull;</span>
                @php
                    $isQrisVerifying = $order->payment_method === 'qris' && $order->isQueued() && !$order->isPaid() && !$order->isCancelled();
                @endphp
                <span class="badge {{ $order->isPaid() ? 'badge-green' : ($isQrisVerifying ? 'badge-blue' : 'badge-yellow') }}" style="font-size:0.65rem;padding:1px 6px">
                    @if($order->isPaid())
                        Lunas
                    @elseif($order->status === 'cancelled')
                        Dibatalkan
                    @elseif($order->isAwaitingPayment())
                        Menunggu Pembayaran
                    @elseif($isQrisVerifying)
                        Menunggu Verifikasi
                    @else
                        Bayar di Kasir
                    @endif
                </span>
            </div>

            <div class="order-preview-items">
                @foreach($order->items->take(3) as $item)
                    <div class="order-preview-item">
                        <span>{{ $item->quantity }}x {{ $item->menu_name }}</span>
                        <span>{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
                @if($order->items->count() > 3)
                    <div style="font-size:0.7rem;color:var(--text-muted);margin-top:2px">
                        + {{ $order->items->count() - 3 }} item lainnya
                    </div>
                @endif
            </div>

            <div class="order-footer-row">
                <div>
                    <div style="font-size:0.7rem;color:var(--text-muted)">Total Pembayaran</div>
                    <div class="order-total-amount">{{ $order->formatted_total }}</div>
                </div>
                <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;justify-content:flex-end">
                    @if($order->isPaid())
                        <a href="{{ $order->receipt_url }}" class="track-btn" style="background:rgba(0,0,0,0.3);color:#fff"><i class="fas fa-receipt" style="font-size:0.7rem"></i> Struk</a>
                    @endif
                    @if($order->isAwaitingPayment())
                        <a href="{{ route('customer.payment.page', $order->order_code) }}" class="track-btn" style="background:#16A34A;color:#fff"><i class="fas fa-credit-card" style="font-size:0.7rem"></i> Bayar</a>
                    @endif
                    <a href="{{ route('customer.orders.show', $order->order_code) }}" class="track-btn">
                        <span>Pantau Live</span>
                        <i class="fas fa-chevron-right" style="font-size:0.65rem"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="text-align:center;padding:3rem 1.5rem">
            <div style="font-size:3rem;margin-bottom:0.75rem"><i class="fas fa-clipboard-list"></i></div>
            <h2 style="font-size:1.15rem;font-weight:800;margin-bottom:0.35rem">Belum Ada Pesanan</h2>
            <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:1.5rem;line-height:1.4">
                @if(!empty($search))
                    Tidak ditemukan pesanan dengan kata kunci tersebut. Periksa kembali kode pesanan atau nomor meja Anda.
                @else
                    Pesanan yang Anda buat akan muncul di sini. Anda juga bisa melacak pesanan dengan memasukkan kode pesanan di atas.
                @endif
            </p>
            <div style="display:flex;gap:8px;justify-content:center">
                <a href="{{ route('customer.menu', 'food') }}" class="btn btn-primary" style="font-size:0.8rem">
                    <i class="fas fa-utensils"></i> Pesan Makanan
                </a>
                <a href="{{ route('customer.menu', 'drink') }}" class="btn btn-outline" style="font-size:0.8rem">
                    <i class="fas fa-mug-hot"></i> Pesan Minuman
                </a>
            </div>
        </div>
    @endforelse
</div>
@endsection

