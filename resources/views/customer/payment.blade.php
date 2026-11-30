@extends('layouts.customer')

@section('title', 'Pembayaran - ' . $order->order_code)

@push('styles')
<style>
    .payment-page { width: 100%; padding: 1.1rem 0.85rem; }

    .payment-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem;
        text-align: center;
        margin-bottom: 1rem;
    }

    .payment-icon { font-size: 3rem; margin-bottom: 0.75rem; color: var(--primary-light); }
    .payment-title { font-size: 1.35rem; font-weight: 800; margin-bottom: 0.35rem; }
    .payment-subtitle { color: var(--text-muted); font-size: 0.84rem; margin-bottom: 1rem; }
    .order-code { font-size: 0.85rem; color: var(--text-muted); }
    .order-code strong { color: var(--primary-light); font-size: 0.98rem; }

    .amount-display {
        background: var(--bg-card2);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.95rem 1.25rem;
        margin: 1rem 0;
    }
    .amount-label { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 3px; }
    .amount-value { font-size: 1.85rem; font-weight: 800; color: var(--primary-light); }

    .pay-btn {
        background: var(--primary);
        color: #fff;
        border: 1.5px solid rgba(255, 227, 221, 0.35);
        border-radius: var(--radius-sm);
        padding: 14px 24px;
        font-family: inherit;
        font-weight: 800;
        font-size: 0.98rem;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.32);
    }
    .pay-btn:hover { background: var(--primary-dark); transform: translateY(-1px); }

    .check-btn {
        margin-top: 0.65rem;
        width: 100%;
        background: var(--bg-card2);
        color: #FFFFFF;
        border: 1px solid rgba(255, 227, 221, 0.35);
        border-radius: var(--radius-sm);
        padding: 10px 16px;
        font-family: inherit;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }
    .check-btn:hover { background: var(--primary); }

    .cash-info {
        background: rgba(21, 128, 61, 0.2);
        border: 1px solid #4ADE80;
        border-radius: var(--radius-sm);
        padding: 1.15rem;
        margin-top: 1rem;
    }

    .order-details { text-align: left; }
    .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 0.86rem; }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: var(--text-muted); }
    .detail-value { font-weight: 600; }

    /* Waiting animation */
    .waiting-indicator {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 0.82rem;
        margin-top: 0.85rem;
    }
    .pulse-dot {
        width: 8px; height: 8px;
        background: #FFFFFF;
        border-radius: 50%;
        animation: pulse 1.4s ease-in-out infinite;
    }
    .pulse-dot:nth-child(2) { animation-delay: 0.2s; }
    .pulse-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes pulse {
        0%, 80%, 100% { transform: scale(0.6); opacity: 0.3; }
        40% { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')
<div class="payment-page">
    @if($order->payment_method === 'cash')
        <div class="payment-card">
            <div class="payment-icon"><i class="fas fa-money-bill-wave"></i></div>
            <h1 class="payment-title">Pesanan Diterima!</h1>
            <p class="payment-subtitle">Silakan bayar ke kasir saat pesanan tiba</p>

            <div class="amount-display">
                <div class="amount-label">Total Pembayaran</div>
                <div class="amount-value">{{ $order->formatted_total }}</div>
            </div>

            <div class="order-code">
                Kode Pesanan: <strong>{{ $order->order_code }}</strong>
            </div>

            <div class="cash-info">
                <p style="font-weight:700;margin-bottom:6px;color:#FFFFFF"><i class="fas fa-info-circle"></i> Instruksi</p>
                <p style="font-size:0.86rem;color:#FFE3DD">Tunjukkan kode pesanan <strong style="color:#FFFFFF">{{ $order->order_code }}</strong> ke kasir saat membayar. Pesanan Anda sedang disiapkan!</p>
            </div>

            <a href="{{ route('customer.order.success', $order->order_code) }}" class="pay-btn" style="margin-top:1.15rem;text-decoration:none">
                <i class="fas fa-check"></i> Lihat Status Pesanan
            </a>
        </div>
    @else
        <div class="payment-card">
            <div class="payment-icon"><i class="fas fa-qrcode"></i></div>
            <h1 class="payment-title">Selesaikan Pembayaran</h1>
            <p class="payment-subtitle">Klik tombol di bawah untuk menampilkan kode QRIS Midtrans</p>

            <div class="order-code">
                Order: <strong>{{ $order->order_code }}</strong>
                &bull; <span><i class="fas fa-{{ $order->order_type === 'drink' ? 'mug-hot' : 'utensils' }}"></i> {{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}</span>
            </div>

            <div style="background:rgba(0,0,0,0.22);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:8px 10px;margin-top:10px;font-size:0.78rem">
                <i class="fas fa-hourglass-half"></i> Selesaikan pembayaran sebelum
                <strong>{{ $order->paymentDeadline()->format('H:i') }} WIB</strong>
                (<span id="countdown-timer">--:--</span>)
                <div style="font-size:0.7rem;color:var(--text-muted);margin-top:2px">Pesanan akan masuk ke kasir otomatis setelah pembayaran berhasil.</div>
            </div>

            <div class="amount-display">
                <div class="amount-label">Total Pembayaran</div>
                <div class="amount-value">{{ $order->formatted_total }}</div>
            </div>

            <button id="pay-btn" class="pay-btn" onclick="openMidtransPayment()">
                <i class="fas fa-qrcode"></i>
                Bayar Sekarang via QRIS
            </button>

            <button type="button" class="check-btn" onclick="checkStatusOnce(true)">
                <i class="fas fa-sync-alt"></i> Cek Status Pembayaran
            </button>

            <div class="waiting-indicator" id="waiting-indicator" style="display:none">
                <div class="pulse-dot"></div>
                <div class="pulse-dot"></div>
                <div class="pulse-dot"></div>
                <span>Menunggu konfirmasi pembayaran...</span>
            </div>
        </div>

        <!-- Order Details -->
        <div class="payment-card">
            <div class="order-details">
                <div style="font-weight:700;margin-bottom:0.85rem">Detail Pesanan</div>
                @foreach($order->items as $item)
                    <div class="detail-row">
                        <span class="detail-label">{{ $item->menu_name }} x{{ $item->quantity }}</span>
                        <span class="detail-value">{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
                <div class="detail-row">
                    <span class="detail-label">PPN {{ rtrim(rtrim(number_format($order->tax_rate, 2, '.', ''), '0'), '.') }}%</span>
                    <span class="detail-value">@include('partials.tax-value', ['amount' => $order->tax, 'waived' => $order->tax_waived_amount])</span>
                </div>
                <div class="detail-row" style="font-weight:800;font-size:1rem">
                    <span>Total</span>
                    <span style="color:var(--primary-light)">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <p style="text-align:center;color:var(--text-muted);font-size:0.78rem;display:flex;align-items:center;justify-content:center;gap:6px">
            <i class="fas fa-shield-alt" style="color:var(--primary-light)"></i>
            Pembayaran aman &amp; terenkripsi via Midtrans
        </p>
    @endif
</div>
@endsection

@push('scripts')
@if($order->payment_method !== 'cash')
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ $clientKey }}"></script>
<script>
    const ORDER_CODE = '{{ $order->order_code }}';
    const SNAP_TOKEN = '{{ $snapToken }}';
    const STATUS_URL = '{{ route('customer.payment.status', $order->order_code) }}';
    const DEADLINE_MS = {{ $order->paymentDeadline()->timestamp * 1000 }};
    let pollHandle = null;

    function updateCountdown() {
        const el = document.getElementById('countdown-timer');
        if (!el) return;
        const diff = Math.max(0, Math.floor((DEADLINE_MS - Date.now()) / 1000));
        const m = String(Math.floor(diff / 60)).padStart(2, '0');
        const s = String(diff % 60).padStart(2, '0');
        el.textContent = `${m}:${s}`;
        if (diff <= 0) {
            checkStatusOnce(false);
        }
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);

    function checkStatusOnce(manual = false) {
        fetch(STATUS_URL + '?sync=1')
            .then(r => r.json())
            .then(data => {
                if ((data.is_paid || data.is_expired) && data.redirect_url) {
                    if (pollHandle) clearInterval(pollHandle);
                    window.location.href = data.redirect_url;
                } else if (manual) {
                    showToast('Pembayaran belum diterima. Silakan scan QRIS terlebih dahulu.', 'warning');
                }
            })
            .catch(() => {
                if (manual) showToast('Gagal memeriksa status pembayaran.', 'error');
            });
    }

    function openMidtransPayment() {
        if (!window.snap || typeof window.snap.pay !== 'function') {
            showToast('Gagal memuat Midtrans. Periksa koneksi internet Anda.', 'error');
            return;
        }
        window.snap.pay(SNAP_TOKEN, {
            uiMode: 'qr',
            language: 'id',
            onSuccess: function() {
                document.getElementById('pay-btn').style.display = 'none';
                document.getElementById('waiting-indicator').style.display = 'flex';
                showToast('Pembayaran diterima! Mengalihkan...', 'success');
                checkStatusOnce(false);
                startPolling();
            },
            onPending: function() {
                document.getElementById('waiting-indicator').style.display = 'flex';
                startPolling();
            },
            onError: function() {
                showToast('Pembayaran gagal. Silakan coba lagi.', 'error');
            },
            onClose: function() {
                checkStatusOnce(false);
            }
        });
    }

    function startPolling() {
        if (pollHandle) return;
        pollHandle = setInterval(() => checkStatusOnce(false), 4000);
    }

    startPolling();
</script>
@endif
@endpush
