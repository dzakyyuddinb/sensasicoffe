@extends('layouts.admin')

@section('title', 'Pesanan ' . $order->order_code)
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', $order->order_code . ' • ' . ($order->order_type === 'drink' ? 'Minuman' : 'Makanan'))

@section('content')
    <!-- Order Status Pill Banner -->
    <div class="card" style="margin-bottom:0.85rem;text-align:center;padding:1rem">
        <span class="badge badge-{{ $order->status_color }}" style="font-size:0.85rem;padding:6px 16px">
            {{ $order->status_label }}
        </span>
        <div style="margin-top:8px">
            <span class="badge {{ $order->isPaid() ? 'badge-green' : 'badge-yellow' }}" style="font-size:0.75rem">
                {!! $order->isPaid() ? '<i class="fas fa-check-circle"></i> Pembayaran Lunas' : '<i class="fas fa-hourglass-half"></i> Belum Dibayar' !!}
            </span>
        </div>
    </div>

    <!-- Customer & Table Card -->
    <div class="card" style="margin-bottom:0.85rem;padding:0.85rem">
        <div style="font-size:0.78rem;font-weight:700;color:var(--text-muted);margin-bottom:6px">INFORMASI PELANGGAN</div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
            <div>
                <div style="font-weight:700;font-size:0.95rem">{{ $order->customer_name }}</div>
                @if($order->customer_phone)
                    <div style="font-size:0.75rem;color:var(--text-muted)">{{ $order->customer_phone }}</div>
                @endif
            </div>
            <div style="text-align:right">
                <div style="font-size:0.7rem;color:var(--text-muted)">Nomor Meja</div>
                <div style="font-weight:800;font-size:1.15rem;color:var(--primary-light)">{{ $order->table_label }}</div>
            </div>
        </div>
        @if($order->notes)
            <div
                style="font-size:0.76rem;color:var(--text-muted);margin-top:6px;padding-top:6px;border-top:1px solid rgba(255,255,255,0.06)">
                <strong>Catatan:</strong> {{ $order->notes }}
            </div>
        @endif
    </div>

    <!-- Ordered Items -->
    <div class="card" style="margin-bottom:0.85rem;padding:0.85rem">
        <div style="font-size:0.78rem;font-weight:700;color:var(--text-muted);margin-bottom:8px">ITEM PESANAN
            ({{ $order->items->count() }})</div>

        <div style="display:flex;flex-direction:column;gap:8px">
            @foreach($order->items as $item)
                <div
                    style="display:flex;justify-content:space-between;align-items:flex-start;padding-bottom:6px;border-bottom:1px solid rgba(255,255,255,0.04)">
                    <div>
                        <div style="font-weight:700;font-size:0.85rem">{{ $item->menu_name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted)">
                            {{ $item->formatted_price }} &times; {{ $item->quantity }}
                            @if($item->notes)
                                <div style="color:var(--warning);font-style:italic">"{{ $item->notes }}"</div>
                            @endif
                        </div>
                    </div>
                    <div style="font-weight:800;font-size:0.85rem;color:var(--primary-light)">{{ $item->formatted_subtotal }}
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top:10px;padding-top:8px;border-top:1px solid var(--border);font-size:0.8rem">
            <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                <span style="color:var(--text-muted)">Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                <span style="color:var(--text-muted)">PPN
                    {{ rtrim(rtrim(number_format($order->tax_rate, 2, '.', ''), '0'), '.') }}%</span>
                <span>@include('partials.tax-value', ['amount' => $order->tax, 'waived' => $order->tax_waived_amount])</span>
            </div>
            <div
                style="display:flex;justify-content:space-between;font-weight:800;font-size:1rem;color:var(--primary-light);margin-top:6px">
                <span>Total</span>
                <span>{{ $order->formatted_total }}</span>
            </div>
        </div>
    </div>

    <!-- Payment Info -->
    <div class="card" style="margin-bottom:0.85rem;padding:0.85rem">
        <div style="font-size:0.78rem;font-weight:700;color:var(--text-muted);margin-bottom:6px">PEMBAYARAN</div>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.82rem">
            <span>Metode: <strong>{{ $order->payment_method_label }}</strong></span>
            <span class="badge {{ $order->isPaid() ? 'badge-green' : 'badge-yellow' }}">
                {{ $order->isPaid() ? 'Lunas' : 'Belum Bayar' }}
            </span>
        </div>

        @if($order->payment_method === 'cash' && !$order->isPaid() && !$order->isCancelled())
            <button class="btn btn-success" onclick="confirmCashPaid()" style="width:100%;margin-top:10px">
                <i class="fas fa-money-bill-wave"></i> Terima Pembayaran Tunai ({{ $order->formatted_total }})
            </button>
        @elseif($order->isPaid())
            <a href="{{ $order->receipt_url }}" target="_blank" class="btn btn-outline btn-sm"
                style="width:100%;margin-top:10px">
                <i class="fas fa-receipt"></i> Lihat Struk Digital
            </a>
        @endif
    </div>

    <!-- Order Status Actions -->
    <div class="card" style="padding:0.85rem">
        <div style="font-size:0.78rem;font-weight:700;color:var(--text-muted);margin-bottom:8px">AKSI PESANAN</div>

        @php
            $steps = [
                ['key' => 'confirmed', 'label' => 'Konfirmasi', 'icon' => 'fa-check'],
                ['key' => 'preparing', 'label' => 'Disiapkan', 'icon' => 'fa-fire'],
                ['key' => 'served', 'label' => 'Dihidangkan', 'icon' => 'fa-concierge-bell'],
                ['key' => 'completed', 'label' => 'Selesai', 'icon' => 'fa-flag-checkered'],
            ];
            $orderRank = ['pending' => 0, 'confirmed' => 1, 'preparing' => 2, 'served' => 3, 'completed' => 4, 'cancelled' => -1];
            $curRank = $orderRank[$order->status] ?? 0;
        @endphp

        @if(!$order->isCancelled())
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-bottom:10px">
                @foreach($steps as $idx => $st)
                    @php
                        $stepRank = $idx + 1;
                        $isCurrent = $order->status === $st['key'];
                        $isPassed = $curRank > $stepRank;
                    @endphp
                    <button type="button" onclick="doStatus('{{ $st['key'] }}')" {{ $isCurrent ? 'disabled' : '' }}
                        style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:9px 4px;border-radius:10px;font-family:inherit;font-size:0.68rem;font-weight:700;cursor:{{ $isCurrent ? 'default' : 'pointer' }};transition:all 0.2s;border:1.5px solid {{ $isCurrent ? '#B9F6CA' : ($isPassed ? 'rgba(185,246,202,0.45)' : 'var(--border)') }};background:{{ $isCurrent ? 'rgba(34,197,94,0.28)' : ($isPassed ? 'rgba(34,197,94,0.1)' : 'var(--card2)') }};color:{{ $isCurrent ? '#FFFFFF' : ($isPassed ? '#B9F6CA' : 'var(--text)') }}">
                        <i class="fas {{ $st['icon'] }}" style="font-size:0.95rem"></i>
                        <span>{{ $st['label'] }}</span>
                    </button>
                @endforeach
            </div>
        @endif

        <div style="display:flex;gap:8px">
            @if(!$order->isCancelled() && !$order->isCompleted())
                <button type="button" class="btn btn-danger btn-sm" onclick="doStatus('cancelled')" style="flex:1">
                    <i class="fas fa-times"></i> Batalkan
                </button>
            @endif
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm" style="flex:1">
                <i class="fas fa-arrow-left"></i> Daftar Pesanan
            </a>
        </div>
    </div>

    <!-- Forms -->
    <form id="status-form" action="" method="POST" style="display:none">
        @csrf @method('PATCH')
        <input type="hidden" name="status" id="status-val">
    </form>

    <form id="cash-form" action="{{ route('admin.orders.cash-paid', $order) }}" method="POST" style="display:none">
        @csrf @method('PATCH')
    </form>
@endsection

@push('scripts')
    <script>
        function doStatus(status) {
            const labels = {
                'confirmed': 'Konfirmasi pesanan ini?',
                'preparing': 'Mulai menyiapkan pesanan di dapur?',
                'served': 'Tandai pesanan sudah dihidangkan ke meja?',
                'completed': 'Selesaikan pesanan ini?',
                'cancelled': 'Batalkan pesanan ini? Stok menu akan dikembalikan otomatis.',
            };
            if (!confirm(labels[status] || 'Ubah status pesanan?')) return;
            const form = document.getElementById('status-form');
            form.action = '{{ route('admin.orders.update-status', $order) }}';
            document.getElementById('status-val').value = status;
            form.submit();
        }

        function confirmCashPaid() {
            if (!confirm('Konfirmasi pembayaran tunai {{ $order->formatted_total }} sudah diterima?')) return;
            document.getElementById('cash-form').submit();
        }
    </script>
@endpush