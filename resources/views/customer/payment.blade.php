@extends('layouts.customer')

@section('title', 'Pembayaran - ' . $order->order_code)

@push('styles')
<style>
    .payment-page { width: 100%; padding: 1rem 0.85rem; }

    .payment-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.15rem;
        text-align: center;
        margin-bottom: 1rem;
    }

    .payment-icon { font-size: 2.4rem; margin-bottom: 0.4rem; color: var(--primary-light); }
    .payment-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 0.25rem; }
    .payment-subtitle { color: var(--text-muted); font-size: 0.82rem; margin-bottom: 0.85rem; }
    .order-code { font-size: 0.82rem; color: var(--text-muted); }
    .order-code strong { color: var(--primary-light); font-size: 0.95rem; }

    .amount-display {
        background: var(--bg-card2);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.75rem 1rem;
        margin: 0.85rem 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .amount-label { font-size: 0.8rem; color: var(--text-muted); }
    .amount-value { font-size: 1.35rem; font-weight: 800; color: var(--primary-light); }

    .snap-embed-wrap {
        width: 100%;
        min-height: 460px;
        border-radius: 12px;
        overflow: hidden;
        background: #FFFFFF;
        margin: 0.75rem 0 0.5rem;
        position: relative;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        text-align: left;
    }
    .snap-embed-wrap iframe {
        width: 100% !important;
        min-height: 480px !important;
        border: 0 !important;
        display: block;
    }
    .snap-loading {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #5C0D0C;
        font-size: 0.85rem;
        font-weight: 700;
        background: #FFFFFF;
        z-index: 2;
    }
    .snap-spinner {
        width: 34px;
        height: 34px;
        border: 3.5px solid #FFE3DD;
        border-top-color: #E62609;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    .pay-btn {
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: var(--radius-sm);
        padding: 12px 20px;
        font-family: inherit;
        font-weight: 800;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        justify-content: center;
    }
    .pay-btn:hover { background: var(--primary-dark); transform: translateY(-1px); }

    .fallback-actions {
        display: flex;
        gap: 8px;
        margin-top: 0.65rem;
    }
    .fallback-btn {
        flex: 1;
        background: var(--bg-card2);
        color: #FFFFFF;
        border: 1px solid rgba(255, 227, 221, 0.35);
        border-radius: var(--radius-sm);
        padding: 9px 10px;
        font-family: inherit;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .fallback-btn:hover { background: var(--primary); border-color: #FFE3DD; }

    .cash-info {
        background: rgba(34,197,94,0.08);
        border: 1px solid rgba(34,197,94,0.2);
        border-radius: var(--radius-sm);
        padding: 1.25rem;
        margin-top: 1.25rem;
    }

    .order-details { text-align: left; }
    .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 0.85rem; }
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
        font-size: 0.8rem;
        margin-top: 0.75rem;
    }
    .pulse-dot {
        width: 7px; height: 7px;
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

            <div class="cash-info" style="margin-top:1rem">
                <p style="font-weight:600;margin-bottom:6px;color:var(--success)"><i class="fas fa-info-circle"></i> Instruksi</p>
                <p style="font-size:0.875rem;color:var(--text-muted)">Tunjukkan kode pesanan <strong style="color:var(--primary-light)">{{ $order->order_code }}</strong> ke kasir saat membayar. Pesanan Anda sedang disiapkan!</p>
            </div>

            <a href="{{ route('customer.order.success', $order->order_code) }}" class="pay-btn" style="margin-top:1.25rem;text-decoration:none">
                <i class="fas fa-check"></i> Lihat Status Pesanan
            </a>
        </div>
    @else
        <div class="payment-card">
            <div class="payment-icon"><i class="fas fa-qrcode"></i></div>
            <h1 class="payment-title">Pembayaran QRIS</h1>
            <p class="payment-subtitle">Scan QRIS di bawah dengan aplikasi e-wallet atau m-banking Anda</p>

            <div class="order-code">
                Order: <strong>{{ $order->order_code }}</strong>
                &bull; <span><i class="fas fa-{{ $order->order_type === 'drink' ? 'mug-hot' : 'utensils' }}"></i> {{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}</span>
            </div>

            <div style="background:rgba(0,0,0,0.22);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:8px 10px;margin-top:10px;font-size:0.78rem">
                <i class="fas fa-hourglass-half"></i> Selesaikan pembayaran sebelum
                <strong>{{ $order->paymentDeadline()->format('H:i') }}</strong>
                (<span id="countdown-timer">--:--</span>)
                <div style="font-size:0.7rem;color:var(--text-muted);margin-top:2px">Pesanan akan masuk ke kasir otomatis setelah pembayaran berhasil.</div>
            </div>

            <div class="amount-display">
                <div class="amount-label">Total Pembayaran</div>
                <div class="amount-value">{{ $order->formatted_total }}</div>
            </div>

            <!-- QRIS Midtrans Snap Embed (tampil langsung di halaman) -->
            <div class="snap-embed-wrap">
                <div class="snap-loading" id="snap-loading">
                    <div class="snap-spinner"></div>
                    <span>Memuat kode QRIS...</span>
                </div>
                <div id="snap-container"></div>
            </div>

            <div class="waiting-indicator" id="waiting-indicator">
                <div class="pulse-dot"></div>
                <div class="pulse-dot"></div>
                <div class="pulse-dot"></div>
                <span>Menunggu pembayaran QRIS terkonfirmasi...</span>
            </div>

            <div class="fallback-actions" id="fallback-actions">
                <button type="button" class="fallback-btn" onclick="checkStatusOnce(true)">
                    <i class="fas fa-sync-alt"></i> Cek Status Bayar
                </button>
                <button type="button" class="fallback-btn" onclick="embedMidtransQris(true)">
                    <i class="fas fa-qrcode"></i> Muat Ulang QRIS
                </button>
            </div>
        </div>

        <!-- Order Details -->
        <div class="payment-card">
            <div class="order-details">
                <div style="font-weight:700;margin-bottom:0.75rem">Detail Pesanan</div>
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
    let snapEmbedded = false;

    function updateCountdown() {
        const el = document.getElementById('countdown-timer');
        if (!el) return;
        const diff = Math.max(0, Math.floor((DEADLINE_MS - Date.now()) / 1000));
        const m = String(Math.floor(diff / 60)).padStart(2, '0');
        const s = String(diff % 60).padStart(2, '0');
        el.textContent = `${m}:${s}`;
        if (diff <= 0) {
            checkStatusOnce();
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

    function startPolling() {
        if (pollHandle) return;
        pollHandle = setInterval(() => checkStatusOnce(false), 4000);
    }

    function embedMidtransQris(forceReload = false) {
        const container = document.getElementById('snap-container');
        const loader = document.getElementById('snap-loading');
        if (!container) return;

        if (!window.snap || typeof window.snap.embed !== 'function') {
            if (loader) {
                loader.innerHTML = '<i class="fas fa-exclamation-triangle" style="font-size:1.6rem;color:#991B1B"></i><span>Gagal memuat QRIS. Periksa koneksi internet Anda.</span>';
            }
            return;
        }

        if (forceReload) {
            container.innerHTML = '';
            snapEmbedded = false;
            if (loader) loader.style.display = 'flex';
        }
        if (snapEmbedded) return;
        snapEmbedded = true;

        try {
            window.snap.embed(SNAP_TOKEN, {
                embedId: 'snap-container',
                uiMode: 'qr',
                language: 'id',
                onSuccess: function() {
                    showToast('Pembayaran berhasil! Mengalihkan ke status pesanan...', 'success');
                    checkStatusOnce(false);
                    startPolling();
                },
                onPending: function() {
                    startPolling();
                },
                onError: function() {
                    showToast('Terjadi kendala pada pembayaran. Silakan muat ulang QRIS.', 'error');
                    if (loader) loader.style.display = 'none';
                },
                onClose: function() {
                    checkStatusOnce(false);
                }
            });

            // Sembunyikan spinner saat iframe Midtrans selesai dipasang
            const observer = new MutationObserver(() => {
                if (container.querySelector('iframe')) {
                    if (loader) loader.style.display = 'none';
                    observer.disconnect();
                }
            });
            observer.observe(container, { childList: true, subtree: true });
            setTimeout(() => { if (loader) loader.style.display = 'none'; }, 3500);
        } catch (e) {
            snapEmbedded = false;
            if (loader) {
                loader.innerHTML = '<i class="fas fa-exclamation-triangle" style="font-size:1.6rem;color:#991B1B"></i><span>Gagal menampilkan QRIS otomatis. Klik Muat Ulang QRIS.</span>';
            }
        }
    }

    window.addEventListener('load', function() {
        embedMidtransQris(false);
        startPolling();
    });
</script>
@endif
@endpush
