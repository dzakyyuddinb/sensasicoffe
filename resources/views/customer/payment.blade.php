@extends('layouts.customer')

@section('title', 'Pembayaran QRIS - ' . $order->order_code)

@push('styles')
<style>
    .payment-page { width: 100%; padding: 1.1rem 0.85rem; }

    .payment-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.15rem;
        text-align: center;
        margin-bottom: 1rem;
    }

    .payment-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 0.25rem; }
    .payment-subtitle { color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.85rem; }
    .order-code { font-size: 0.82rem; color: var(--text-muted); }
    .order-code strong { color: var(--primary-light); font-size: 0.94rem; }

    .deadline-box {
        background: rgba(0, 0, 0, 0.24);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 10px;
        padding: 8px 10px;
        margin-top: 10px;
        font-size: 0.78rem;
    }

    .amount-display {
        background: var(--bg-card2);
        border: 1.5px solid rgba(255, 227, 221, 0.32);
        border-radius: var(--radius-sm);
        padding: 0.85rem 1rem;
        margin: 0.9rem 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        text-align: left;
    }
    .amount-label { font-size: 0.72rem; color: var(--text-muted); margin-bottom: 2px; }
    .amount-value { font-size: 1.55rem; font-weight: 800; color: #FFFFFF; line-height: 1.15; }

    .copy-btn {
        background: #FFFFFF;
        color: #5C0D0C;
        border: none;
        border-radius: 8px;
        padding: 8px 12px;
        font-family: inherit;
        font-size: 0.75rem;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.25);
    }
    .copy-btn:hover { background: #FFE3DD; }

    .qris-frame {
        background: #FFFFFF;
        border-radius: 14px;
        padding: 14px;
        margin: 0.85rem 0;
        color: #111827;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }
    .qris-merchant-name {
        font-weight: 800;
        font-size: 0.92rem;
        color: #111827;
        margin-bottom: 4px;
    }
    .qris-merchant-sub {
        font-size: 0.72rem;
        color: #4B5563;
        margin-bottom: 10px;
    }
    .qris-image {
        width: 100%;
        max-width: 260px;
        height: auto;
        border-radius: 8px;
        display: block;
        margin: 0 auto;
    }
    .qris-download-btn {
        margin-top: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #111827;
        color: #FFFFFF;
        text-decoration: none;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 9px 16px;
        border-radius: 8px;
        width: 100%;
    }
    .qris-download-btn:hover { background: #1F2937; }

    .qris-missing-box {
        background: #B45309;
        border: 1.5px solid #FDE68A;
        color: #FFFFFF;
        border-radius: 12px;
        padding: 12px;
        margin: 0.85rem 0;
        font-size: 0.78rem;
        line-height: 1.45;
        text-align: left;
    }

    .steps-guide {
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 227, 221, 0.22);
        border-radius: 10px;
        padding: 10px 12px;
        text-align: left;
        font-size: 0.75rem;
        line-height: 1.5;
        margin-bottom: 0.95rem;
        color: #FFE3DD;
    }
    .steps-guide ol { padding-left: 1.15rem; margin-top: 4px; }
    .steps-guide li { margin-bottom: 2px; }

    .proof-box {
        background: var(--bg-card2);
        border: 1.5px dashed rgba(255, 227, 221, 0.45);
        border-radius: 12px;
        padding: 12px;
        text-align: left;
        margin-bottom: 0.9rem;
    }
    .proof-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
    }
    .proof-input {
        width: 100%;
        background: rgba(0, 0, 0, 0.22);
        border: 1px solid rgba(255, 227, 221, 0.3);
        border-radius: 8px;
        padding: 7px;
        color: #FFFFFF;
        font-family: inherit;
        font-size: 0.76rem;
    }

    .confirm-pay-btn {
        background: #15803D;
        color: #FFFFFF;
        border: 2px solid #86EFAC;
        border-radius: var(--radius-sm);
        padding: 14px 20px;
        font-family: inherit;
        font-weight: 800;
        font-size: 0.98rem;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.34);
    }
    .confirm-pay-btn:hover { background: #166534; transform: translateY(-1px); }
    .confirm-pay-btn:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

    .order-details { text-align: left; }
    .detail-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 0.84rem; }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: var(--text-muted); }
    .detail-value { font-weight: 600; }
</style>
@endpush

@section('content')
<div class="payment-page">
    @if(($stepTotal ?? 1) > 1)
        <div class="payment-card" style="padding:0.85rem 1rem;text-align:left;background:#7A1404;border:1.5px solid #FFE3DD">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:5px">
                <span style="font-weight:800;font-size:0.82rem;color:#FFFFFF">
                    <i class="fas fa-layer-group" style="color:#FFE3DD"></i>
                    Pembayaran {{ $stepCurrent }} dari {{ $stepTotal }} &bull; {{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}
                </span>
                <span style="background:#FACC15;color:#1C1917;font-size:0.65rem;font-weight:800;padding:2px 8px;border-radius:50px">
                    {{ $stepCurrent }}/{{ $stepTotal }}
                </span>
            </div>
            @if(!empty($completedSiblings) && $completedSiblings->isNotEmpty())
                @foreach($completedSiblings as $sib)
                    <div style="font-size:0.74rem;color:#86EFAC;font-weight:700;margin-bottom:3px">
                        <i class="fas fa-check-circle"></i>
                        Pesanan {{ $sib->order_type === 'drink' ? 'Minuman' : 'Makanan' }} ({{ $sib->order_code }}) sudah dikirim ke kasir.
                    </div>
                @endforeach
            @endif
            @if(!empty($nextUnpaidOrder))
                @php $nextLabel = $nextUnpaidOrder->order_type === 'drink' ? 'Minuman' : 'Makanan'; @endphp
                <div style="font-size:0.74rem;color:#FFE3DD;line-height:1.4">
                    Setelah klik <strong>Saya Sudah Bayar</strong>, Anda otomatis diarahkan ke pembayaran QRIS <strong>{{ $nextLabel }}</strong> ({{ $nextUnpaidOrder->formatted_total }}).
                </div>
            @endif
        </div>
    @endif

    <div class="payment-card">
        <div style="font-size:2.2rem;color:var(--primary-light);margin-bottom:0.35rem"><i class="fas fa-qrcode"></i></div>
        <h1 class="payment-title">Pembayaran QRIS</h1>
        <p class="payment-subtitle">
            Divisi <strong>{{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}</strong>
        </p>

        <div class="order-code">
            Order: <strong>{{ $order->order_code }}</strong>
            &bull; {{ $order->table_label }}
        </div>

        <div class="deadline-box">
            <i class="fas fa-hourglass-half"></i> Selesaikan &amp; konfirmasi sebelum
            <strong>{{ $order->paymentDeadline()->format('H:i') }} WIB</strong>
            (<span id="countdown-timer">--:--</span>)
        </div>

        <div class="amount-display">
            <div>
                <div class="amount-label">Total yang Harus Dibayar</div>
                <div class="amount-value">{{ $order->formatted_total }}</div>
            </div>
            <button type="button" class="copy-btn" onclick="copyNominal()">
                <i class="fas fa-copy"></i> Salin Nominal
            </button>
        </div>

        @if($qris)
            <div class="qris-frame">
                <div class="qris-merchant-name">{{ $qris['name'] }}</div>
                <div class="qris-merchant-sub">QRIS &bull; {{ $qris['label'] }}</div>
                <img src="{{ $qris['url'] }}" alt="QRIS {{ $qris['name'] }}" class="qris-image">
                <a href="{{ $qris['url'] }}" download="QRIS-{{ \Illuminate\Support\Str::slug($qris['name']) }}.png" class="qris-download-btn">
                    <i class="fas fa-download"></i> Unduh Gambar QRIS
                </a>
            </div>
        @else
            <div class="qris-missing-box">
                <strong><i class="fas fa-exclamation-triangle"></i> Gambar QRIS belum diunggah</strong><br>
                Admin divisi {{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }} belum mengunggah gambar QRIS di sistem. Anda tetap dapat memindai QRIS fisik di kasir lalu tekan tombol <strong>Saya Sudah Bayar</strong> di bawah.
            </div>
        @endif

        <div class="steps-guide">
            <strong style="color:#FFFFFF"><i class="fas fa-list-ol"></i> Cara Pembayaran:</strong>
            <ol>
                <li>Scan atau unduh gambar QRIS di atas menggunakan aplikasi e-wallet atau m-banking.</li>
                <li>Masukkan nominal persis <strong style="color:#FFFFFF">{{ $order->formatted_total }}</strong> lalu selesaikan pembayaran.</li>
                <li>Tekan tombol <strong style="color:#FFFFFF">Saya Sudah Bayar</strong> di bawah agar pesanan segera diproses kasir.</li>
            </ol>
        </div>

        <form action="{{ route('customer.payment.confirm', $order->order_code) }}" method="POST" enctype="multipart/form-data" id="confirm-qris-form">
            @csrf

            <div class="proof-box">
                <label class="proof-label" for="payment-proof-input">
                    <span><i class="fas fa-receipt"></i> Upload Bukti Pembayaran</span>
                </label>
                <input type="file" name="payment_proof" id="payment-proof-input" class="proof-input" accept="image/*">
                <div style="font-size:0.7rem;color:var(--text-muted);margin-top:4px">
                    Screenshot bukti transfer membantu kasir memverifikasi lebih cepat (JPG/PNG/WebP, maks 4MB).
                </div>
                @error('payment_proof')
                    <div style="font-size:0.74rem;color:#FFE08A;margin-top:4px">{{ $message }}</div>
                @enderror
                <img id="proof-preview" src="" alt="Preview bukti"
                     style="display:none;width:100%;max-height:180px;object-fit:contain;border-radius:8px;margin-top:8px;background:#fff">
            </div>

            @php
                $nextLabelBtn = !empty($nextUnpaidOrder)
                    ? ($nextUnpaidOrder->order_type === 'drink' ? 'Minuman' : 'Makanan')
                    : null;
            @endphp
            <button type="submit" class="confirm-pay-btn" id="confirm-pay-btn">
                <i class="fas fa-check-circle"></i>
                <span id="confirm-pay-text">
                    {{ $nextLabelBtn ? "Saya Sudah Bayar & Lanjut Bayar {$nextLabelBtn}" : 'Saya Sudah Bayar' }}
                </span>
            </button>

            @if(!empty($nextUnpaidOrder))
                <div style="margin-top:0.7rem;text-align:center">
                    <a href="{{ route('customer.payment.page', $nextUnpaidOrder->order_code) }}"
                       style="font-size:0.75rem;color:#FFE3DD;text-decoration:underline;font-weight:600">
                        Atau bayar pesanan {{ $nextLabelBtn }} ({{ $nextUnpaidOrder->formatted_total }}) terlebih dahulu &rarr;
                    </a>
                </div>
            @endif
        </form>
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
</div>
@endsection

@push('scripts')
<script>
    const RAW_AMOUNT = '{{ (int) $order->total_amount }}';
    const STATUS_URL = '{{ route('customer.payment.status', $order->order_code) }}';
    const DEADLINE_MS = {{ $order->paymentDeadline()->timestamp * 1000 }};
    let expiredChecked = false;

    function copyNominal() {
        const done = () => showToast('Nominal Rp {{ number_format($order->total_amount, 0, ',', '.') }} disalin!', 'success');
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(RAW_AMOUNT).then(done).catch(() => fallbackCopy(RAW_AMOUNT, done));
        } else {
            fallbackCopy(RAW_AMOUNT, done);
        }
    }

    function fallbackCopy(text, onDone) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); onDone(); } catch (e) {}
        document.body.removeChild(ta);
    }

    document.getElementById('payment-proof-input')?.addEventListener('change', function() {
        const preview = document.getElementById('proof-preview');
        const file = this.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    document.getElementById('confirm-qris-form')?.addEventListener('submit', function() {
        const btn = document.getElementById('confirm-pay-btn');
        const txt = document.getElementById('confirm-pay-text');
        if (btn) btn.disabled = true;
        if (txt) txt.textContent = 'Mengirim Konfirmasi...';
    });

    function updateCountdown() {
        const el = document.getElementById('countdown-timer');
        if (!el) return;
        const diff = Math.max(0, Math.floor((DEADLINE_MS - Date.now()) / 1000));
        const m = String(Math.floor(diff / 60)).padStart(2, '0');
        const s = String(diff % 60).padStart(2, '0');
        el.textContent = `${m}:${s}`;
        if (diff <= 0 && !expiredChecked) {
            expiredChecked = true;
            fetch(STATUS_URL)
                .then(r => r.json())
                .then(data => {
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                })
                .catch(() => {});
        }
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>
@endpush
