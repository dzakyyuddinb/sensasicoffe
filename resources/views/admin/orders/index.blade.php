@extends('layouts.admin')

@section('title', 'Pesanan Masuk')
@section('page-title', 'Pesanan Masuk')
@section('page-subtitle', 'Kelola pesanan yang sudah dibayar & pesanan tunai')

@section('content')
<!-- Mobile Search & Filter -->
<div class="card" style="margin-bottom:0.85rem;padding:0.85rem">
    <form action="{{ route('admin.orders.index') }}" method="GET" style="display:flex;flex-direction:column;gap:8px">
        <div style="position:relative">
            <i class="fas fa-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.8rem"></i>
            <input type="text" name="search" class="form-control" style="padding-left:30px;font-size:0.82rem"
                   value="{{ request('search') }}" placeholder="Cari kode pesanan, nama, atau nomor meja...">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">
            @php
                $statusLabels = [
                    'pending'   => 'Menunggu Konfirmasi',
                    'confirmed' => 'Dikonfirmasi',
                    'preparing' => 'Disiapkan',
                    'served'    => 'Dihidangkan',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp
            <select name="status" class="form-control" style="font-size:0.78rem">
                <option value="">Semua Status</option>
                @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ $statusLabels[$s] ?? ucfirst($s) }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="date" class="form-control" style="font-size:0.78rem" value="{{ request('date') }}">
        </div>
        <div style="display:flex;gap:6px">
            <button type="submit" class="btn btn-primary btn-sm" style="flex:1">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- Mobile Order Cards List -->
<div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.65rem">
        <span style="font-size:0.82rem;font-weight:700">Daftar Pesanan</span>
        <span style="font-size:0.75rem;color:var(--text-muted)">{{ $orders->total() }} pesanan</span>
    </div>

    @forelse($orders as $order)
        <div class="card" style="margin-bottom:0.75rem;padding:0.85rem">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
                <div>
                    <span style="font-weight:800;color:var(--primary-light);font-size:0.85rem">{{ $order->order_code }}</span>
                    <span style="font-size:0.68rem;color:var(--text-muted);margin-left:4px">
                        &bull; {{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}
                    </span>
                    <div style="font-size:0.95rem;font-weight:700;margin-top:2px">{{ $order->customer_name }}</div>
                </div>
                <div style="text-align:right">
                    <span class="badge badge-{{ $order->status_color }}" style="font-size:0.68rem">{{ $order->status_label }}</span>
                    <div style="font-size:0.7rem;color:var(--text-muted);margin-top:2px">{{ ($order->queued_at ?? $order->created_at)->diffForHumans() }}</div>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-top:1px solid rgba(255,255,255,0.06);border-bottom:1px solid rgba(255,255,255,0.06);margin:6px 0;font-size:0.78rem">
                <div>
                    <strong style="color:var(--primary-light)">{{ $order->table_label }}</strong>
                    <span style="color:var(--text-muted);margin-left:6px">&bull; {{ $order->items->count() }} item</span>
                    <span style="color:var(--text-muted);margin-left:6px">&bull; {{ $order->payment_method_label }}</span>
                </div>
                <div>
                    <span class="badge {{ $order->isPaid() ? 'badge-green' : 'badge-yellow' }}" style="font-size:0.65rem">
                        {{ $order->isPaid() ? 'Lunas' : 'Belum Bayar' }}
                    </span>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px">
                <div>
                    <span style="font-size:0.72rem;color:var(--text-muted)">Total:</span>
                    <div style="font-weight:800;font-size:0.95rem;color:var(--primary-light)">{{ $order->formatted_total }}</div>
                </div>
                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">
                    <i class="fas fa-eye"></i> Detail
                </a>
            </div>

            @if(!$order->isCancelled() && !$order->isCompleted())
                @php
                    $quickSteps = [
                        ['key' => 'confirmed', 'label' => 'Konfirmasi',  'icon' => 'fa-check'],
                        ['key' => 'preparing', 'label' => 'Disiapkan',   'icon' => 'fa-fire'],
                        ['key' => 'served',    'label' => 'Dihidangkan', 'icon' => 'fa-concierge-bell'],
                        ['key' => 'completed', 'label' => 'Selesai',     'icon' => 'fa-flag-checkered'],
                    ];
                    $rankMap = ['pending' => 0, 'confirmed' => 1, 'preparing' => 2, 'served' => 3, 'completed' => 4];
                    $cur = $rankMap[$order->status] ?? 0;
                @endphp
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:5px;margin-top:8px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.06)">
                    @foreach($quickSteps as $i => $st)
                        @php
                            $isCur = $order->status === $st['key'];
                            $isDone = $cur > ($i + 1);
                        @endphp
                        <button type="button"
                                onclick="quickStatus({{ $order->id }}, '{{ $st['key'] }}', '{{ $st['label'] }}')"
                                {{ $isCur ? 'disabled' : '' }}
                                style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;padding:6px 2px;border-radius:8px;font-family:inherit;font-size:0.64rem;font-weight:700;cursor:{{ $isCur ? 'default' : 'pointer' }};border:1px solid {{ $isCur ? '#B9F6CA' : ($isDone ? 'rgba(185,246,202,0.4)' : 'var(--border)') }};background:{{ $isCur ? 'rgba(34,197,94,0.28)' : ($isDone ? 'rgba(34,197,94,0.08)' : 'var(--card2)') }};color:{{ $isCur ? '#FFFFFF' : ($isDone ? '#B9F6CA' : 'var(--text)') }}">
                            <i class="fas {{ $st['icon'] }}" style="font-size:0.78rem"></i>
                            <span>{{ $st['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <div class="card" style="text-align:center;padding:2.5rem 1rem;color:var(--text-muted)">
            <i class="fas fa-inbox" style="font-size:2.5rem;opacity:0.3;margin-bottom:8px;display:block"></i>
            Tidak ada pesanan ditemukan
        </div>
    @endforelse

    @if($orders->hasPages())
        <div style="margin-top:0.75rem">
            {{ $orders->links() }}
        </div>
    @endif
</div>

<form id="status-form" method="POST" style="display:none">
    @csrf @method('PATCH')
    <input type="hidden" name="status" id="quick-status-val" value="confirmed">
</form>
@endsection

@push('scripts')
<script>
    function quickStatus(orderId, status, label) {
        if (!confirm(`Ubah status pesanan menjadi "${label}"?`)) return;
        const form = document.getElementById('status-form');
        form.action = `/admin/orders/${orderId}/status`;
        document.getElementById('quick-status-val').value = status;
        form.submit();
    }
</script>
@endpush
