@extends('layouts.customer')

@section('title', 'Checkout')

@push('styles')
<style>
    .checkout-page { width: 100%; padding: 1rem 0.85rem; }
    .page-header { margin-bottom: 1rem; }
    .page-header h1 { font-size: 1.35rem; font-weight: 800; }
    .page-header p { font-size: 0.8rem; color: var(--text-muted); margin-top: 2px; }

    .checkout-layout { display: flex; flex-direction: column; gap: 1rem; width: 100%; }

    /* Steps */
    .steps {
        display: flex;
        align-items: center;
        gap: 0;
        margin-bottom: 1.25rem;
    }
    .step {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .step-num {
        width: 24px; height: 24px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.75rem;
    }
    .step.done .step-num { background: var(--success); color: white; }
    .step.active .step-num { background: var(--primary); color:#fff; }
    .step.inactive .step-num { background: var(--bg-card); border: 1px solid var(--border); color: var(--text-muted); }
    .step.inactive { color: var(--text-muted); }
    .step-line { flex: 1; height: 2px; background: var(--border); margin: 0 8px; }

    /* Form section */
    .form-section {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .form-section-title {
        font-size: 0.92rem;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-grid { display: flex; flex-direction: column; gap: 0.85rem; }

    .form-group { }
    .form-label { display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 4px; }
    .form-label .req { color: var(--danger); }
    .form-control {
        width: 100%;
        background: var(--bg-card2);
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 9px 12px;
        color: var(--text);
        font-family: inherit;
        font-size: 0.85rem;
        transition: border-color 0.2s;
    }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(92,13,12,0.1); }
    .form-hint { font-size: 0.72rem; color: var(--text-muted); margin-top: 3px; }
    .error-msg { font-size: 0.74rem; color: var(--danger); margin-top: 3px; }

    /* Payment methods */
    .payment-grid { display: flex; flex-direction: column; gap: 8px; }

    .payment-option { position: relative; }
    .payment-option input { position: absolute; opacity: 0; }
    .payment-card {
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .payment-card:hover { border-color: rgba(92,13,12,0.4); }
    .payment-option input:checked + .payment-card {
        border-color: var(--primary);
        background: rgba(92,13,12,0.08);
    }
    .payment-icon { font-size: 1.6rem; flex-shrink: 0; }
    .payment-name { font-weight: 700; font-size: 0.85rem; }
    .payment-desc { font-size: 0.72rem; color: var(--text-muted); margin-top: 2px; }

    /* Order Summary */
    .order-summary {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem;
    }
    .summary-title { font-size: 0.95rem; font-weight: 700; margin-bottom: 0.85rem; }

    .summary-item { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px; font-size: 0.82rem; }
    .summary-item-name { flex: 1; }
    .summary-item-qty { color: var(--text-muted); font-size: 0.78rem; }

    .summary-divider { border: none; border-top: 1px solid var(--border); margin: 10px 0; }

    .summary-row { display: flex; justify-content: space-between; font-size: 0.82rem; margin-bottom: 6px; }
    .summary-row.total { font-weight: 800; font-size: 1rem; color:var(--primary-light); }
    .summary-row .muted { color: var(--text-muted); }

    .submit-btn {
        width: 100%;
        background: var(--primary);
        color:#fff;
        border: none;
        border-radius: var(--radius-sm);
        padding: 14px;
        font-family: inherit;
        font-weight: 800;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .submit-btn:hover { background: var(--primary-dark); transform: translateY(-1px); }
    .submit-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
</style>
@endpush

@section('content')
<div class="checkout-page">
    <div class="page-header">
        <h1><i class="fas fa-credit-card"></i> Checkout</h1>
        <p>Lengkapi data diri dan pilih metode pembayaran</p>
    </div>

    <!-- Steps -->
    <div class="steps">
        <div class="step done">
            <div class="step-num"><i class="fas fa-check" style="font-size:0.7rem"></i></div>
            <span>Keranjang</span>
        </div>
        <div class="step-line"></div>
        <div class="step active">
            <div class="step-num">2</div>
            <span>Checkout</span>
        </div>
        <div class="step-line"></div>
        <div class="step inactive">
            <div class="step-num">3</div>
            <span>Pembayaran</span>
        </div>
    </div>

    <div class="checkout-layout">
        <!-- Form -->
        <div>
            <form action="{{ route('customer.checkout.store') }}" method="POST" id="checkout-form">
                @csrf

                <!-- Data Diri -->
                <div class="form-section">
                    <div class="form-section-title">
                        <span><i class="fas fa-user"></i></span> Data Pemesan
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" name="customer_name" class="form-control"
                                   placeholder="Masukkan nama Anda"
                                   value="{{ old('customer_name') }}" required>
                            @error('customer_name') <div class="error-msg">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nomor Meja <span class="req">*</span></label>
                            @if($scannedTable)
                                <input type="text" name="table_number" class="form-control"
                                       value="{{ $scannedTable }}" readonly required
                                       style="opacity:.9;font-weight:700">
                                <div class="form-hint">
                                    <i class="fas fa-qrcode"></i> Terisi otomatis dari QR meja.
                                    <a href="{{ route('customer.table.reset') }}" style="color:var(--primary-light)">Bukan meja ini?</a>
                                </div>
                            @else
                                <input type="text" name="table_number" class="form-control"
                                       placeholder="Contoh: 5"
                                       value="{{ old('table_number') }}" required>
                            @endif
                            @error('table_number') <div class="error-msg">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. WhatsApp / Telp <span style="color:var(--text-muted);font-weight:500">(opsional)</span></label>
                            <input type="tel" name="customer_phone" class="form-control"
                                   placeholder="08xxxxxxxxxx"
                                   value="{{ old('customer_phone') }}">
                        </div>

                    </div>

                    <div class="form-group" style="margin-top:1rem">
                        <label class="form-label">Catatan Pesanan</label>
                        <textarea name="notes" class="form-control" rows="2"
                                  placeholder="Contoh: tidak pakai bawang, sambal terpisah...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="form-section">
                    <div class="form-section-title">
                        <span><i class="fas fa-credit-card"></i></span> Metode Pembayaran
                    </div>

                    <div class="payment-grid">
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="pm-qris" value="qris"
                                   {{ old('payment_method') === 'qris' ? 'checked' : '' }} required>
                            <label class="payment-card" for="pm-qris">
                                <div class="payment-icon"><i class="fas fa-qrcode"></i></div>
                                <div class="payment-name">QRIS</div>
                                <div class="payment-desc">Scan & bayar</div>
                            </label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="pm-cash" value="cash"
                                   {{ old('payment_method') === 'cash' ? 'checked' : '' }}>
                            <label class="payment-card" for="pm-cash">
                                <div class="payment-icon"><i class="fas fa-money-bill-wave"></i></div>
                                <div class="payment-name">Tunai</div>
                                <div class="payment-desc">Bayar ke kasir</div>
                            </label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="pm-transfer" value="bank_transfer"
                                   {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}>
                            <label class="payment-card" for="pm-transfer">
                                <div class="payment-icon"><i class="fas fa-building-columns"></i></div>
                                <div class="payment-name">Transfer Bank</div>
                                <div class="payment-desc">Virtual account</div>
                            </label>
                        </div>
                    </div>
                    @error('payment_method') <div class="error-msg" style="margin-top:8px">{{ $message }}</div> @enderror
                </div>

                <!-- Submit only from sidebar button -->
                <button type="submit" id="submit-hidden" style="display:none"></button>
            </form>
        </div>

        <!-- Summary -->
        <div>
            <div class="order-summary">
                <div class="summary-title"><i class="fas fa-clipboard-list"></i> Ringkasan Pesanan</div>
            @if(count($groups) > 1)
                <div style="background:rgba(92,13,12,0.15);border:1px solid rgba(92,13,12,0.35);border-radius:10px;padding:8px 10px;margin-bottom:0.75rem;font-size:0.74rem;line-height:1.4;color:var(--text)">
                    <i class="fas fa-info-circle" style="color:var(--primary-light)"></i>
                    Makanan dan minuman dibayar ke penerima berbeda, sehingga dibuat <strong>2 pesanan terpisah</strong> dengan pembayaran masing-masing.
                </div>
            @endif

                @foreach($cart['items'] as $item)
                    <div class="summary-item">
                        <div>
                            <div class="summary-item-name">{{ $item['name'] }}</div>
                            <div class="summary-item-qty">x{{ $item['quantity'] }}</div>
                        </div>
                        <div style="font-weight:600;white-space:nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                    </div>
                @endforeach

                <hr class="summary-divider">

                <div class="summary-row">
                    <span class="muted">Subtotal</span>
                    <span>Rp {{ number_format($cart['subtotal'] ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="muted">PPN {{ rtrim(rtrim(number_format($cart['tax_rate'] ?? 10, 2, '.', ''), '0'), '.') }}%</span>
                    <span>@include('partials.tax-value', ['amount' => $cart['tax'] ?? 0, 'waived' => $cart['tax_waived'] ?? 0])</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>Rp {{ number_format($cart['total'] ?? 0, 0, ',', '.') }}</span>
                </div>

                <button type="button" class="submit-btn" onclick="document.getElementById('checkout-form').submit()" id="place-order-btn">
                    <i class="fas fa-check-circle"></i>
                    <span id="btn-text">Buat Pesanan</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('checkout-form').addEventListener('submit', function() {
        const btn = document.getElementById('place-order-btn');
        const txt = document.getElementById('btn-text');
        btn.disabled = true;
        txt.textContent = 'Memproses...';
    });
</script>
@endpush
