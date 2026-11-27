@extends('layouts.customer')

@section('title', 'Struk ' . $order->order_code . ' - Sensasi Coffe')

@push('styles')
    <style>
        .receipt-page {
            width: 100%;
            padding: 0.9rem 0.85rem 1.5rem;
        }

        .receipt-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.85rem;
        }

        .back-link {
            color: var(--text);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0, 0, 0, 0.25);
            padding: 6px 12px;
            border-radius: 50px;
        }

        /* Thermal Receipt Card (putih bersih agar tajam saat diunduh PNG) */
        .receipt-paper {
            background: #FFFFFF;
            color: #1F1210;
            border-radius: 14px;
            padding: 1.35rem 1.15rem;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
            position: relative;
            overflow: hidden;
        }

        .receipt-header {
            text-align: center;
            padding-bottom: 0.85rem;
            border-bottom: 2px dashed #E5D0CC;
        }

        .receipt-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
            margin: 0 auto 6px;
            display: block;
        }

        .receipt-brand {
            font-size: 1.15rem;
            font-weight: 800;
            color: #5C0D0C;
            letter-spacing: 0.6px;
        }

        .receipt-sub {
            font-size: 0.72rem;
            color: #7A4A42;
            margin-top: 2px;
        }

        .receipt-paid-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #DCFCE7;
            color: #15803D;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 50px;
            margin-top: 8px;
            letter-spacing: 0.4px;
        }

        .receipt-meta {
            padding: 0.85rem 0;
            border-bottom: 2px dashed #E5D0CC;
            font-size: 0.78rem;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .meta-label {
            color: #7A4A42;
        }

        .meta-value {
            font-weight: 700;
            color: #1F1210;
            text-align: right;
        }

        .receipt-items {
            padding: 0.85rem 0;
            border-bottom: 2px dashed #E5D0CC;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .receipt-item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            font-size: 0.8rem;
        }

        .receipt-item-name {
            font-weight: 700;
            color: #1F1210;
        }

        .receipt-item-sub {
            font-size: 0.72rem;
            color: #7A4A42;
        }

        .receipt-item-note {
            font-size: 0.7rem;
            color: #9A3412;
            font-style: italic;
        }

        .receipt-item-total {
            font-weight: 700;
            color: #1F1210;
            white-space: nowrap;
        }

        .receipt-totals {
            padding: 0.85rem 0 0.7rem;
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 0.8rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            color: #573631;
        }

        .total-row.grand {
            margin-top: 4px;
            padding-top: 8px;
            border-top: 1px solid #E5D0CC;
            font-size: 1rem;
            font-weight: 800;
            color: #5C0D0C;
        }

        .receipt-footer {
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 2px dashed #E5D0CC;
            text-align: center;
            font-size: 0.72rem;
            color: #7A4A42;
            line-height: 1.5;
        }

        .receipt-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.6rem;
            margin-top: 1rem;
        }

        .action-btn {
            border: none;
            border-radius: 12px;
            padding: 12px 14px;
            font-family: inherit;
            font-weight: 800;
            font-size: 0.86rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-download {
            background: #FFFFFF;
            color: #5C0D0C;
        }

        .btn-share {
            background: var(--primary);
            color: #FFFFFF;
            border: 1.5px solid rgba(255, 255, 255, 0.25);
        }

        .share-fallback {
            display: none;
            margin-top: 0.75rem;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.85rem;
            gap: 8px;
        }

        .share-fallback.open {
            display: flex;
            flex-direction: column;
        }
    </style>
@endpush

@section('content')
    <div class="receipt-page">
        <div class="receipt-top-bar">
            <a href="{{ route('customer.orders.show', $order->order_code) }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Detail Pesanan
            </a>
            <span style="font-size:0.74rem;color:var(--text-muted);font-weight:700">Struk Digital</span>
        </div>

        <!-- Area yang akan ditangkap ke PNG -->
        <div id="receipt-capture" class="receipt-paper">
            <div class="receipt-header">
                <img src="/images/logo.png" alt="Sensasi Coffe" class="receipt-logo" onerror="this.style.display='none'">
                <div class="receipt-brand">SENSASI COFFE</div>
                <div class="receipt-sub">Bukti Transaksi</div>
                <div class="receipt-paid-pill">
                    <i class="fas fa-check-circle"></i> LUNAS
                </div>
            </div>

            <div class="receipt-meta">
                <div class="meta-row">
                    <span class="meta-label">Kode Pesanan</span>
                    <span class="meta-value">{{ $order->order_code }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Tanggal Bayar</span>
                    <span class="meta-value">{{ ($order->paid_at ?? $order->created_at)->format('d/m/Y H:i') }} WIB</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Nama Pemesan</span>
                    <span class="meta-value">{{ $order->customer_name }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Meja</span>
                    <span class="meta-value">{{ $order->table_label }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Kategori</span>
                    <span class="meta-value">{{ $order->order_type === 'drink' ? 'Minuman' : 'Makanan' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Metode Bayar</span>
                    <span class="meta-value">{{ $order->payment_method_label }}</span>
                </div>
            </div>

            <div class="receipt-items">
                @foreach($order->items as $item)
                    <div class="receipt-item-row">
                        <div>
                            <div class="receipt-item-name">{{ $item->menu_name }}</div>
                            <div class="receipt-item-sub">{{ $item->quantity }} &times; {{ $item->formatted_price }}</div>
                            @if($item->notes)
                                <div class="receipt-item-note">Catatan: {{ $item->notes }}</div>
                            @endif
                        </div>
                        <div class="receipt-item-total">{{ $item->formatted_subtotal }}</div>
                    </div>
                @endforeach
            </div>

            <div class="receipt-totals">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="total-row">
                    <span>PPN {{ rtrim(rtrim(number_format($order->tax_rate, 2, '.', ''), '0'), '.') }}%</span>
                    <span>@include('partials.tax-value', ['amount' => $order->tax, 'waived' => $order->tax_waived_amount, 'freeColor' => '#15803D'])</span>
                </div>
                <div class="total-row grand">
                    <span>TOTAL BAYAR</span>
                    <span>{{ $order->formatted_total }}</span>
                </div>
            </div>

            <div class="receipt-footer">
                <div>Terima kasih telah memesan di <strong>Sensasi Coffe</strong>!</div>
                <div>Simpan struk ini sebagai bukti pembayaran sah.</div>
            </div>
        </div>

        <div class="receipt-actions">
            <button type="button" id="btn-download-png" class="action-btn btn-download" onclick="downloadReceiptPng()">
                <i class="fas fa-download"></i> Unduh PNG
            </button>
            <button type="button" id="btn-share-receipt" class="action-btn btn-share" onclick="shareReceipt()">
                <i class="fas fa-share-nodes"></i> Bagikan
            </button>
        </div>

        <!-- Fallback opsi bagikan jika Web Share API tidak tersedia (mis. desktop) -->
        <div id="share-fallback" class="share-fallback">
            <div style="font-size:0.78rem;font-weight:700">Bagikan Struk:</div>
            <div style="display:flex;gap:8px">
                <a id="wa-share-link" href="#" target="_blank" rel="noopener" class="btn btn-primary"
                    style="flex:1;background:#16A34A;font-size:0.8rem">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
                <button type="button" onclick="copyReceiptLink()" class="btn btn-outline" style="flex:1;font-size:0.8rem">
                    <i class="fas fa-copy"></i> Salin Link
                </button>
            </div>
        </div>

        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline" style="width:100%;margin-top:0.75rem">
            <i class="fas fa-plus"></i> Pesan Menu Lagi
        </a>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        const ORDER_CODE = '{{ $order->order_code }}';
        const RECEIPT_URL = '{{ $order->receipt_url }}';
        const SHARE_TEXT = 'Struk Pembayaran Sensasi Coffe\nKode: {{ $order->order_code }}\nTotal: {{ $order->formatted_total }}\nLihat struk: ' + RECEIPT_URL;

        async function renderReceiptBlob() {
            const el = document.getElementById('receipt-capture');
            const canvas = await html2canvas(el, {
                scale: 2,
                backgroundColor: '#ffffff',
                useCORS: true,
            });
            return new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
        }

        async function downloadReceiptPng() {
            const btn = document.getElementById('btn-download-png');
            const prev = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyiapkan...';

            try {
                const blob = await renderReceiptBlob();
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `struk-${ORDER_CODE}.png`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
                showToast('Struk PNG berhasil diunduh.');
            } catch (e) {
                showToast('Gagal mengunduh gambar struk.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = prev;
            }
        }

        async function shareReceipt() {
            const btn = document.getElementById('btn-share-receipt');
            const prev = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyiapkan...';

            try {
                if (navigator.share) {
                    try {
                        const blob = await renderReceiptBlob();
                        const file = new File([blob], `struk-${ORDER_CODE}.png`, { type: 'image/png' });
                        if (navigator.canShare && navigator.canShare({ files: [file] })) {
                            await navigator.share({
                                title: `Struk ${ORDER_CODE} - Sensasi Coffe`,
                                text: `Bukti pembayaran Sensasi Coffe (${ORDER_CODE})`,
                                files: [file],
                            });
                            return;
                        }
                    } catch (fileErr) {
                        if (fileErr && fileErr.name === 'AbortError') return;
                    }

                    try {
                        await navigator.share({
                            title: `Struk ${ORDER_CODE} - Sensasi Coffe`,
                            text: SHARE_TEXT,
                            url: RECEIPT_URL,
                        });
                        return;
                    } catch (urlErr) {
                        if (urlErr && urlErr.name === 'AbortError') return;
                    }
                }

                // Fallback untuk desktop / browser tanpa Web Share API
                const wa = document.getElementById('wa-share-link');
                wa.href = 'https://wa.me/?text=' + encodeURIComponent(SHARE_TEXT);
                document.getElementById('share-fallback').classList.add('open');
                copyReceiptLink();
            } finally {
                btn.disabled = false;
                btn.innerHTML = prev;
            }
        }

        function copyReceiptLink() {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(RECEIPT_URL)
                    .then(() => showToast('Link struk disalin ke clipboard.'))
                    .catch(() => { });
            }
        }
    </script>
@endpush