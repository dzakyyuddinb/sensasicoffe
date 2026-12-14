@extends('layouts.customer')

@section('title', 'Pesanan Berhasil!')

@push('styles')
    <style>
        .success-page {
            width: 100%;
            padding: 1.5rem 0.85rem;
            text-align: center;
        }

        .success-animation {
            width: 80px;
            height: 80px;
            background: #15803D;
            border: 3px solid #86EFAC;
            color: #FFFFFF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
            animation: scaleIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes scaleIn {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .success-title { font-size: 1.6rem; font-weight: 800; margin-bottom: 0.4rem; }
        .success-sub { color: var(--text-muted); margin-bottom: 1.4rem; font-size: 0.88rem; }

        .order-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            text-align: left;
            margin-bottom: 1.25rem;
            animation: fadeUp 0.5s ease 0.2s both;
        }

        .order-code-display {
            background: var(--bg-card2);
            border: 2px dashed var(--primary);
            border-radius: var(--radius-sm);
            padding: 0.9rem;
            text-align: center;
            margin-bottom: 1rem;
        }

        .order-code-label { font-size: 0.72rem; color: var(--text-muted); margin-bottom: 4px; }
        .order-code-value { font-size: 1.35rem; font-weight: 800; color:var(--primary-light); letter-spacing: 1.5px; }

        .cash-qr-box {
            background: rgba(0, 0, 0, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: var(--radius-sm);
            padding: 0.9rem;
            text-align: center;
            margin-bottom: 1rem;
            font-size: 0.76rem;
            line-height: 1.45;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 0.85rem;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: var(--text-muted); }
        .info-value { font-weight: 600; }

        .status-flow {
            display: flex;
            justify-content: center;
            gap: 0;
            margin: 1.25rem 0;
            animation: fadeUp 0.5s ease 0.3s both;
        }
        .status-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            flex: 1;
            position: relative;
        }
        .status-step::after {
            content: '';
            position: absolute;
            top: 18px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: var(--border);
        }
        .status-step:last-child::after { display: none; }

        .status-circle {
            width: 36px; height: 36px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; font-weight: 800; position: relative; z-index: 1;
            box-shadow: 0 3px 10px rgba(0,0,0,0.28);
        }
        .status-circle.done { background: #16A34A; color: #FFFFFF; border: 2px solid #86EFAC; }
        .status-circle.pending { background: #FACC15; color: #1C1917; border: 2px solid #CA8A04; }
        .status-circle.waiting { background: #7A1404; border: 2px solid rgba(255,227,221,0.45); color: #FFD2C8; }
        .status-label { font-size: 0.7rem; color: #FFE3DD; font-weight: 600; text-align: center; }

        .pay-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.74rem;
            font-weight: 800;
        }
        .pay-pill-paid { background: #15803D; color: #FFFFFF; border: 1px solid #166534; }
        .pay-pill-wait { background: #FACC15; color: #1C1917; border: 1px solid #CA8A04; }
        .pay-pill-verify { background: #2563EB; color: #FFFFFF; border: 1px solid #1D4ED8; }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
            animation: fadeUp 0.5s ease 0.4s both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
@endpush

@section('content')
    <div class="success-page">
        <div class="success-animation"><i class="fas fa-check-circle"></i></div>
        <h1 class="success-title">Pesanan Berhasil!</h1>
        <p class="success-sub">
            @if($order->isPaid())
                Pembayaran lunas. Pesanan Anda sedang diproses oleh kasir.
            @elseif($order->payment_method === 'qris')
                Konfirmasi pembayaran QRIS terkirim! Kasir sedang memverifikasi pembayaran QRIS Anda.
            @else
                Pesanan masuk ke kasir. Tunjukkan kode atau QR di bawah saat membayar tunai.
            @endif
        </p>

        <div class="order-card">
            <div class="order-code-display">
                <div class="order-code-label">KODE PESANAN</div>
                <div class="order-code-value">{{ $order->order_code }}</div>
            </div>

            @if(!$order->isPaid() && in_array($order->payment_method, ['cash', 'qris'], true))
                <div class="cash-qr-box" id="cash-qr-wrap">
                    <div style="margin-bottom:8px">
                        @if($order->payment_method === 'qris')
                            <i class="fas fa-qrcode"></i> Menunggu verifikasi pembayaran QRIS oleh kasir divisi <strong>{{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}</strong>. Tunjukkan kode <strong>{{ $order->order_code }}</strong> atau QR ini jika diminta.
                        @else
                            <i class="fas fa-qrcode"></i> Tunjukkan kode <strong>{{ $order->order_code }}</strong> atau QR ini ke kasir untuk diproses dan melakukan pembayaran tunai.
                        @endif
                    </div>
                    <div id="order-qr" data-code="{{ $order->order_code }}"
                         style="display:inline-block;background:#ffffff;padding:14px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.25)"></div>
                    @if($order->payment_proof_url)
                        <div style="margin-top:8px;font-size:0.72rem;color:#86EFAC">
                            <i class="fas fa-check-circle"></i> Bukti pembayaran QRIS sudah terlampir.
                        </div>
                    @endif
                </div>
            @endif

            <div class="info-row">
                <span class="info-label">Nama</span>
                <span class="info-value">{{ $order->customer_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nomor Meja</span>
                <span class="info-value">{{ $order->table_label }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Pembayaran</span>
                <span class="info-value">{{ $order->payment_method_label }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status Bayar</span>
                <span class="info-value">
                    <span id="success-pay-status" class="pay-pill {{ $order->isPaid() ? 'pay-pill-paid' : ($order->payment_method === 'qris' ? 'pay-pill-verify' : 'pay-pill-wait') }}">
                        @if($order->isPaid())
                            <i class="fas fa-check-circle"></i> Lunas
                        @elseif($order->payment_method === 'qris')
                            <i class="fas fa-clock"></i> Menunggu Verifikasi
                        @else
                            <i class="fas fa-hourglass-half"></i> Menunggu
                        @endif
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Subtotal</span>
                <span class="info-value">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">PPN {{ rtrim(rtrim(number_format($order->tax_rate, 2, '.', ''), '0'), '.') }}%</span>
                <span class="info-value">@include('partials.tax-value', ['amount' => $order->tax, 'waived' => $order->tax_waived_amount])</span>
            </div>
            <div class="info-row">
                <span class="info-label">Total</span>
                <span class="info-value" style="color:var(--primary-light);font-size:1.05rem">{{ $order->formatted_total }}</span>
            </div>
        </div>

        <!-- Status flow -->
        <div class="status-flow">
            <div class="status-step">
                <div class="status-circle done"><i class="fas fa-check" style="font-size:0.8rem"></i></div>
                <div class="status-label">Pesanan<br>Dibuat</div>
            </div>
            <div class="status-step">
                <div class="status-circle {{ $order->isConfirmed() || $order->isPreparing() || $order->isServed() || $order->isCompleted() ? 'done' : 'pending' }}">
                    {!! $order->isConfirmed() || $order->isPreparing() || $order->isServed() || $order->isCompleted() ? '<i class="fas fa-check"></i>' : '2' !!}
                </div>
                <div class="status-label">Dikonfirmasi<br>Kasir</div>
            </div>
            <div class="status-step">
                <div class="status-circle {{ $order->isPreparing() || $order->isServed() || $order->isCompleted() ? 'done' : 'waiting' }}">
                    {!! $order->isPreparing() || $order->isServed() || $order->isCompleted() ? '<i class="fas fa-check"></i>' : '3' !!}
                </div>
                <div class="status-label">Sedang<br>Disiapkan</div>
            </div>
            <div class="status-step">
                <div class="status-circle {{ $order->isServed() || $order->isCompleted() ? 'done' : 'waiting' }}">
                    {!! $order->isServed() || $order->isCompleted() ? '<i class="fas fa-check"></i>' : '4' !!}
                </div>
                <div class="status-label">Dihidangkan</div>
            </div>
        </div>

        @if(!empty($nextUnpaidOrder))
            @php $nextLabel = $nextUnpaidOrder->order_type === 'drink' ? 'Minuman' : 'Makanan'; @endphp
            <div class="order-card" style="background:#7A1404;border:2px solid #86EFAC;text-align:center">
                <div style="font-size:0.78rem;font-weight:800;color:#86EFAC;margin-bottom:4px">
                    <i class="fas fa-qrcode"></i> 1 PEMBAYARAN LAGI BELUM SELESAI
                </div>
                <div style="font-size:0.86rem;color:#FFFFFF;font-weight:700;margin-bottom:4px">
                    Pesanan {{ $nextLabel }} &bull; {{ $nextUnpaidOrder->formatted_total }}
                </div>
                <div style="font-size:0.74rem;color:#FFE3DD;margin-bottom:10px">
                    Kode: <strong>{{ $nextUnpaidOrder->order_code }}</strong>
                </div>
                <a href="{{ route('customer.payment.page', $nextUnpaidOrder->order_code) }}" class="btn"
                   style="width:100%;padding:12px;background:#15803D;color:#FFFFFF;border:1.5px solid #86EFAC;font-weight:800">
                    <i class="fas fa-qrcode"></i> Lanjut Bayar QRIS {{ $nextLabel }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        @elseif(!empty($completedSiblings) && $completedSiblings->isNotEmpty())
            <div class="order-card" style="padding:0.95rem 1rem">
                <div style="font-size:0.74rem;font-weight:800;color:var(--text-muted);margin-bottom:6px">
                    <i class="fas fa-layer-group"></i> PESANAN PASANGAN ANDA
                </div>
                @foreach($completedSiblings as $sib)
                    <a href="{{ route('customer.orders.show', $sib->order_code) }}"
                       style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 10px;background:var(--bg-card2);border:1px solid rgba(255,227,221,0.25);border-radius:10px;text-decoration:none;color:#FFFFFF;font-size:0.8rem">
                        <span>
                            <strong>{{ $sib->order_type === 'drink' ? 'Minuman' : 'Makanan' }}</strong>
                            &bull; {{ $sib->order_code }}
                        </span>
                        <span style="font-weight:800;color:var(--primary-light)">{{ $sib->formatted_total }} <i class="fas fa-chevron-right" style="font-size:0.65rem"></i></span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="action-buttons">
            <a href="{{ route('customer.orders.show', $order->order_code) }}" class="btn btn-primary"
                style="width:100%;padding:12px">
                <i class="fas fa-clock"></i> Pantau Status Pesanan <i class="fas fa-arrow-right"></i>
            </a>
            <div style="display:flex;gap:8px">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline" style="flex:1">
                    <i class="fas fa-plus"></i> Pesan Lagi
                </a>
                @if($order->isPaid())
                    <a href="{{ $order->receipt_url }}" class="btn btn-outline" style="flex:1" id="success-receipt-btn">
                        <i class="fas fa-receipt"></i> Lihat Struk
                    </a>
                @else
                    <a href="{{ $order->receipt_url }}" class="btn btn-outline" style="flex:1;display:none" id="success-receipt-btn">
                        <i class="fas fa-receipt"></i> Lihat Struk
                    </a>
                @endif
            </div>
            @if(!$order->isPaid())
                <div id="receipt-pending-note" style="font-size:0.74rem;color:var(--text-muted);margin-top:2px">
                    {{ $order->payment_method === 'qris' ? 'Struk digital tersedia setelah kasir mengonfirmasi pembayaran QRIS.' : 'Struk digital tersedia setelah pembayaran tunai diterima kasir.' }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
@if(!$order->isPaid())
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

    // Pantau jika kasir menerima pembayaran tunai saat pelanggan masih di halaman ini
    const poll = setInterval(() => {
        fetch('/api/orders/{{ $order->order_code }}/status')
            .then(r => r.json())
            .then(data => {
                if (data.is_paid) {
                    clearInterval(poll);
                    const ps = document.getElementById('success-pay-status');
                    if (ps) { ps.className = 'pay-pill pay-pill-paid'; ps.innerHTML = '<i class="fas fa-check-circle"></i> Lunas'; }
                    const qr = document.getElementById('cash-qr-wrap');
                    if (qr) qr.style.display = 'none';
                    const rb = document.getElementById('success-receipt-btn');
                    if (rb) rb.style.display = 'inline-flex';
                    const note = document.getElementById('receipt-pending-note');
                    if (note) note.style.display = 'none';
                }
            })
            .catch(() => {});
    }, 4000);
</script>
@endif
@endpush
