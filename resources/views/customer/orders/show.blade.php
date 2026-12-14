@extends('layouts.customer')

@section('title', 'Lacak Pesanan ' . $order->order_code . ' - Sensasi Coffe')

@push('styles')
<style>
    .track-page {
        width: 100%;
        padding: 1rem 0.85rem;
    }

    .track-nav {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 0.85rem;
        font-size: 0.78rem;
    }
    .track-nav a {
        color: var(--text-muted);
        text-decoration: none;
    }
    .track-nav a:hover {
        color:var(--primary-light);
    }

    /* Live Header Card */
    .live-header-card {
        background: linear-gradient(135deg, #B01D06 0%, #8F1805 100%);
        border: 2px solid rgba(92,13,12, 0.35);
        border-radius: var(--radius);
        padding: 1.15rem;
        text-align: center;
        margin-bottom: 1rem;
        position: relative;
        overflow: hidden;
    }
    .live-header-card::before {
        content: '';
        position: absolute;
        top: -30%;
        left: 50%;
        transform: translateX(-50%);
        width: 160px;
        height: 120px;
        background: radial-gradient(circle, rgba(92,13,12, 0.2) 0%, transparent 70%);
        pointer-events: none;
    }

    .live-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #15803D;
        border: 1px solid #166534;
        color: #FFFFFF;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 4px 11px;
        border-radius: 50px;
        margin-bottom: 0.5rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.28);
    }
    .live-dot {
        width: 7px;
        height: 7px;
        background: #86EFAC;
        border-radius: 50%;
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.6); opacity: 0.4; }
    }

    .track-order-code {
        font-size: 1.35rem;
        font-weight: 800;
        color:var(--primary-light);
        letter-spacing: 1px;
    }
    .track-table-info {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* Step Progress Timeline */
    .timeline-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem 1rem;
        margin-bottom: 1rem;
    }

    .timeline-title {
        font-size: 0.85rem;
        font-weight: 800;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .timeline-flow {
        display: flex;
        flex-direction: column;
        gap: 0;
        position: relative;
    }

    .timeline-step {
        display: flex;
        gap: 12px;
        position: relative;
        padding-bottom: 1.25rem;
    }
    .timeline-step:last-child {
        padding-bottom: 0;
    }

    /* Connecting vertical line */
    .timeline-step::before {
        content: '';
        position: absolute;
        left: 17px;
        top: 34px;
        bottom: 0;
        width: 2px;
        background: var(--border);
    }
    .timeline-step:last-child::before {
        display: none;
    }
    .timeline-step.completed::before {
        background: #16A34A;
    }

    .step-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
    }

    .step-icon-wrap.completed {
        background: #16A34A;
        color: #FFFFFF;
        border: 2px solid #86EFAC;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    .step-icon-wrap.current {
        background: #FFFFFF;
        color: #E62609;
        border: 2px solid #FFE3DD;
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.28);
        animation: stepPulse 2s infinite;
    }
    @keyframes stepPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.55); }
        50% { box-shadow: 0 0 0 8px rgba(255, 255, 255, 0); }
    }
    .step-icon-wrap.waiting {
        background: #7A1404;
        border: 2px solid rgba(255, 227, 221, 0.45);
        color: #FFD2C8;
    }

    .step-details {
        flex: 1;
        padding-top: 4px;
    }
    .step-name {
        font-size: 0.88rem;
        font-weight: 700;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .step-desc {
        font-size: 0.74rem;
        color: var(--text-muted);
        line-height: 1.35;
        margin-top: 2px;
    }

    /* Cancelled Alert Box */
    .cancelled-box {
        background: #7F1D1D;
        border: 1.5px solid #FCA5A5;
        color: #FFFFFF;
        border-radius: var(--radius);
        padding: 1rem;
        margin-bottom: 1rem;
        text-align: center;
        box-shadow: 0 6px 18px rgba(0,0,0,0.32);
        color: #f87171;
    }

    /* Order Details Card */
    .details-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .details-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .detail-item-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 6px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        font-size: 0.82rem;
    }
    .detail-item-row:last-child {
        border-bottom: none;
    }

    .summary-math {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid var(--border);
        font-size: 0.8rem;
    }
    .summary-math-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 4px;
        color: var(--text-muted);
    }
    .summary-math-row.grand-total {
        font-size: 0.95rem;
        font-weight: 800;
        color:var(--primary-light);
        margin-top: 6px;
    }

    /* Action Buttons */
    .action-stack {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    /* Badges — solid high-contrast colors */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 0.72rem;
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
<div class="track-page">
    <div class="track-nav">
        <a href="{{ route('customer.orders.index') }}">
            <i class="fas fa-arrow-left"></i> Semua Pesanan
        </a>
        <span style="color:var(--text-muted)">&bull;</span>
        <span style="color:var(--text-muted)">{{ $order->order_code }}</span>
    </div>

    <!-- Live Header Card -->
    <div class="live-header-card">
        <div class="live-indicator">
            <span class="live-dot"></span>
            <span>PEMBARUAN REAL-TIME</span>
        </div>
        <div class="track-order-code" id="display-order-code">{{ $order->order_code }}</div>
        <div class="track-table-info">
            {{ $order->customer_name }} &bull; <strong style="color:var(--primary-light)">{{ $order->table_label }}</strong>
        </div>
        <div style="margin-top:8px">
            <span class="badge badge-{{ $order->status_color }}" id="display-status-badge">
                {{ $order->status_label }}
            </span>
        </div>
    </div>

    @php
        $step = match($order->status) {
            'pending'   => 1,
            'confirmed', 'preparing' => 2,
            'served'    => 3,
            'completed' => 4,
            'cancelled' => -1,
            default     => 1,
        };
    @endphp

    @if($order->isCancelled())
        <div class="cancelled-box">
            <div style="font-size:1.8rem;margin-bottom:4px"><i class="fas fa-times-circle"></i></div>
            <div style="font-weight:800;font-size:0.95rem">Pesanan Telah Dibatalkan</div>
            <div style="font-size:0.75rem;margin-top:2px">@if($order->payment_method !== 'cash' && $order->payment_status === 'failed')Waktu pembayaran habis atau pembayaran gagal. Silakan buat pesanan baru.@else Silakan hubungi kasir atau buat pesanan baru.@endif</div>
        </div>
    @else
        @if(!empty($nextUnpaidOrder))
            @php $nextLabel = $nextUnpaidOrder->order_type === 'drink' ? 'Minuman' : 'Makanan'; @endphp
            <div style="background:#7A1404;border:1.5px solid #86EFAC;border-radius:12px;padding:10px 12px;margin-bottom:0.85rem;text-align:center">
                <div style="font-size:0.75rem;color:#FFE3DD;margin-bottom:8px">
                    <i class="fas fa-qrcode" style="color:#86EFAC"></i>
                    Pesanan <strong>{{ $nextLabel }}</strong> ({{ $nextUnpaidOrder->order_code }}) belum dibayar.
                </div>
                <a href="{{ route('customer.payment.page', $nextUnpaidOrder->order_code) }}" class="btn"
                   style="width:100%;background:#15803D;color:#FFFFFF;border:1.5px solid #86EFAC;font-weight:800;font-size:0.82rem">
                    <i class="fas fa-qrcode"></i> Lanjut Bayar QRIS {{ $nextLabel }} ({{ $nextUnpaidOrder->formatted_total }})
                </a>
            </div>
        @endif

        @if($order->isAwaitingPayment())
            <div id="awaiting-payment-banner" style="background:rgba(0,0,0,0.25);border:1px solid rgba(255,255,255,0.25);border-radius:12px;padding:10px 12px;margin-bottom:0.85rem;font-size:0.78rem;line-height:1.45">
                <i class="fas fa-hourglass-half"></i> Pesanan belum masuk ke kasir. Selesaikan pembayaran sebelum <strong>{{ $order->paymentDeadline()->format('H:i') }} WIB</strong>, jika tidak pesanan dibatalkan otomatis.
            </div>
        @endif
        <!-- Step Progress Timeline -->
        <div class="timeline-card">
            <div class="timeline-title">
                <span>PROGRES HIDANGAN</span>
                <span style="font-size:0.72rem;font-weight:600;color:var(--text-muted)" id="display-last-update">
                    {{ $order->updated_at->diffForHumans() }}
                </span>
            </div>

            <div class="timeline-flow" id="timeline-flow-container">
                <!-- Step 1: Diterima -->
                <div class="timeline-step {{ $step > 1 ? 'completed' : ($step === 1 ? 'current' : 'waiting') }}" id="step-node-1">
                    <div class="step-icon-wrap {{ $step > 1 ? 'completed' : ($step === 1 ? 'current' : 'waiting') }}" id="step-icon-1">
                        @if($step > 1) <i class="fas fa-check"></i> @else <i class="fas fa-file-pen"></i> @endif
                    </div>
                    <div class="step-details">
                        <div class="step-name">
                            Pesanan Diterima
                            @if($step === 1) <span class="badge badge-yellow" style="font-size:0.6rem">Menunggu Kasir</span> @endif
                        </div>
                        <div class="step-desc">Pesanan Anda telah masuk ke sistem antrean café.</div>
                    </div>
                </div>

                <!-- Step 2: Disiapkan -->
                <div class="timeline-step {{ $step > 2 ? 'completed' : ($step === 2 ? 'current' : 'waiting') }}" id="step-node-2">
                    <div class="step-icon-wrap {{ $step > 2 ? 'completed' : ($step === 2 ? 'current' : 'waiting') }}" id="step-icon-2">
                        @if($step > 2) <i class="fas fa-check"></i> @else <i class="fas fa-fire-burner"></i> @endif
                    </div>
                    <div class="step-details">
                        <div class="step-name">
                            Sedang Disiapkan
                            @if($step === 2) <span class="badge badge-orange" style="font-size:0.6rem">Dapur / Barista</span> @endif
                        </div>
                        <div class="step-desc">Koki dan barista sedang meracik hidangan lezat Anda.</div>
                    </div>
                </div>

                <!-- Step 3: Dihidangkan -->
                <div class="timeline-step {{ $step > 3 ? 'completed' : ($step === 3 ? 'current' : 'waiting') }}" id="step-node-3">
                    <div class="step-icon-wrap {{ $step > 3 ? 'completed' : ($step === 3 ? 'current' : 'waiting') }}" id="step-icon-3">
                        @if($step > 3) <i class="fas fa-check"></i> @else <i class="fas fa-utensils"></i> @endif
                    </div>
                    <div class="step-details">
                        <div class="step-name">
                            Sudah Dihidangkan
                            @if($step === 3) <span class="badge badge-green" style="font-size:0.6rem">Di Meja Anda</span> @endif
                        </div>
                        <div class="step-desc">Pesanan siap dinikmati langsung di meja {{ $order->table_number }}.</div>
                    </div>
                </div>

                <!-- Step 4: Selesai -->
                <div class="timeline-step {{ $step >= 4 ? 'completed' : 'waiting' }}" id="step-node-4">
                    <div class="step-icon-wrap {{ $step >= 4 ? 'completed' : 'waiting' }}" id="step-icon-4">
                        @if($step >= 4) <i class="fas fa-check"></i> @else <i class="fas fa-star"></i> @endif
                    </div>
                    <div class="step-details">
                        <div class="step-name">Pesanan Selesai</div>
                        <div class="step-desc">Terima kasih atas pesanan Anda di Sensasi Coffe!</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Order Items Details -->
    <div class="details-card">
        <div class="details-title">RINCIAN PESANAN</div>
        @foreach($order->items as $item)
            <div class="detail-item-row">
                <div>
                    <div style="font-weight:700">{{ $item->menu_name }}</div>
                    <div style="font-size:0.74rem;color:var(--text-muted)">
                        {{ $item->formatted_price }} &times; {{ $item->quantity }}
                        @if($item->notes)
                            <span style="color:var(--warning);font-style:italic">({{ $item->notes }})</span>
                        @endif
                    </div>
                </div>
                <div style="font-weight:800;color:var(--primary-light)">{{ $item->formatted_subtotal }}</div>
            </div>
        @endforeach

        <div class="summary-math">
            <div class="summary-math-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="summary-math-row">
                <span>PPN {{ rtrim(rtrim(number_format($order->tax_rate, 2, '.', ''), '0'), '.') }}%</span>
                <span>@include('partials.tax-value', ['amount' => $order->tax, 'waived' => $order->tax_waived_amount])</span>
            </div>
            <div class="summary-math-row grand-total">
                <span>Total</span>
                <span>{{ $order->formatted_total }}</span>
            </div>
        </div>
    </div>

    <!-- Payment Status Info -->
    @php
        $isQrisVerifying = $order->payment_method === 'qris' && $order->isQueued() && !$order->isPaid() && !$order->isCancelled();
    @endphp
    <div class="details-card">
        <div class="details-title">STATUS PEMBAYARAN</div>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.82rem">
            <div>Metode: <strong>{{ $order->payment_method_label }}</strong></div>
            <span class="badge {{ $order->isPaid() ? 'badge-green' : ($isQrisVerifying ? 'badge-blue' : 'badge-yellow') }}" id="display-payment-badge">
                @if($order->isPaid())
                    <i class="fas fa-check-circle"></i> Lunas
                @elseif($isQrisVerifying)
                    <i class="fas fa-clock"></i> Menunggu Verifikasi
                @else
                    <i class="fas fa-hourglass-half"></i> Belum Bayar
                @endif
            </span>
        </div>
        @if(!$order->isPaid() && !$order->isCancelled() && ($order->payment_method === 'cash' || $isQrisVerifying))
            <div id="cash-qr-box" style="background:rgba(0,0,0,0.22);border:1px solid rgba(255,255,255,0.25);border-radius:10px;padding:10px;font-size:0.75rem;margin-top:8px;text-align:center">
                @if($isQrisVerifying)
                    <div style="margin-bottom:8px"><i class="fas fa-qrcode"></i> Konfirmasi QRIS Anda sedang diverifikasi kasir. Tunjukkan kode <strong>{{ $order->order_code }}</strong> atau QR ini jika diperlukan.</div>
                @else
                    <div style="margin-bottom:8px"><i class="fas fa-lightbulb"></i> Tunjukkan kode <strong>{{ $order->order_code }}</strong> atau QR ini kepada kasir untuk diproses lalu bayar tunai.</div>
                @endif
                <div id="order-qr" data-code="{{ $order->order_code }}" style="display:inline-block;background:#ffffff;padding:14px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.25)"></div>
                @if($order->payment_proof_url)
                    <div style="margin-top:8px;font-size:0.72rem;color:#86EFAC">
                        <i class="fas fa-check-circle"></i> Bukti pembayaran QRIS terlampir
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="action-stack">
        @if($order->isPaid())
            <a href="{{ $order->receipt_url }}" class="btn btn-primary" id="receipt-btn">
                <i class="fas fa-receipt"></i> Lihat Struk
            </a>
        @else
            <a href="{{ $order->receipt_url }}" class="btn btn-primary" id="receipt-btn" style="display:none">
                <i class="fas fa-receipt"></i> Lihat Struk
            </a>
        @endif

        @if($order->isAwaitingPayment())
            <a href="{{ route('customer.payment.page', $order->order_code) }}" class="btn btn-primary" id="continue-pay-btn">
                <i class="fas fa-credit-card"></i> Lanjutkan Pembayaran
            </a>
        @endif

        <a href="{{ route('customer.menu', 'food') }}" class="btn btn-outline">
            <i class="fas fa-plus"></i> Pesan Menu Tambahan
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const orderCode = '{{ $order->order_code }}';
    let currentStep = {{ $step }};
    let currentStatus = '{{ $order->status }}';

    function pollOrderStatus() {
        fetch(`/api/orders/${orderCode}/status`)
            .then(r => r.json())
            .then(data => {
                if (!data || data.error) return;

                // Update updated time
                const lastUpdateEl = document.getElementById('display-last-update');
                if (lastUpdateEl) lastUpdateEl.textContent = data.updated_at;

                // Check if status changed
                if (data.status !== currentStatus) {
                    currentStatus = data.status;
                    currentStep = data.step_index;

                    // Update Status Badge
                    const badge = document.getElementById('display-status-badge');
                    if (badge) {
                        badge.className = `badge badge-${data.status_color}`;
                        badge.textContent = data.status_label;
                    }

                    // Update Steps UI
                    updateStepsUI(data.step_index);

                    // Show Toast Notification to customer
                    showToast(`<i class="fas fa-bell"></i> Status pesanan Anda: ${data.status_label}`, 'success');

                    // If audio allowed, beep or chime
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.frequency.setValueAtTime(587.33, ctx.currentTime);
                        gain.gain.setValueAtTime(0.1, ctx.currentTime);
                        osc.start();
                        osc.stop(ctx.currentTime + 0.3);
                    } catch (e) {}
                }

                // Update payment status badge
                const payBadge = document.getElementById('display-payment-badge');
                if (payBadge) {
                    payBadge.className = data.is_paid ? 'badge badge-green' : (data.is_submitted ? 'badge badge-blue' : 'badge badge-yellow');
                    const rb = document.getElementById('receipt-btn'); if (rb && data.is_paid) rb.style.display = '';
                    const qrBox = document.getElementById('cash-qr-box'); if (qrBox && data.is_paid) qrBox.style.display = 'none';
                    const awaitBanner = document.getElementById('awaiting-payment-banner'); if (awaitBanner && (data.is_paid || data.is_submitted)) awaitBanner.style.display = 'none';
                    const contBtn = document.getElementById('continue-pay-btn'); if (contBtn && (data.is_paid || data.is_submitted)) contBtn.style.display = 'none';
                    payBadge.innerHTML = data.is_paid
                        ? '<i class="fas fa-check-circle"></i> Lunas'
                        : (data.is_submitted ? '<i class="fas fa-clock"></i> Menunggu Verifikasi' : '<i class="fas fa-hourglass-half"></i> Belum Bayar');
                }
            })
            .catch(() => {});
    }

    function updateStepsUI(stepIndex) {
        for (let i = 1; i <= 4; i++) {
            const node = document.getElementById(`step-node-${i}`);
            const icon = document.getElementById(`step-icon-${i}`);
            if (!node || !icon) continue;

            node.classList.remove('completed', 'current', 'waiting');
            icon.classList.remove('completed', 'current', 'waiting');

            if (i < stepIndex) {
                node.classList.add('completed');
                icon.classList.add('completed');
                icon.innerHTML = '<i class="fas fa-check"></i>';
            } else if (i === stepIndex) {
                node.classList.add('current');
                icon.classList.add('current');
            } else {
                node.classList.add('waiting');
                icon.classList.add('waiting');
            }
        }
    }

    // Auto poll every 4 seconds
    setInterval(pollOrderStatus, 4000);
</script>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const qrEl = document.getElementById('order-qr');
    if (qrEl && window.QRCode) {
        new QRCode(qrEl, {
            text: qrEl.dataset.code,
            width: 180,
            height: 180,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    }
</script>
@endpush
