@extends('layouts.customer')

@section('title', 'Keranjang Belanja')

@push('styles')
    <style>
        .cart-page {
            width: 100%;
            padding: 1rem 0.85rem;
        }

        .page-header {
            margin-bottom: 1rem;
        }

        .page-header h1 {
            font-size: 1.35rem;
            font-weight: 800;
        }

        .page-header p {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .cart-layout {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            width: 100%;
        }

        /* Cart items */
        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .cart-empty {
            text-align: center;
            padding: 3rem 1.5rem;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .cart-empty-icon {
            font-size: 3.5rem;
            margin-bottom: 0.75rem;
        }

        .cart-empty h2 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .cart-empty p {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 1.25rem;
        }

        .cart-item {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 0.85rem;
            display: flex;
            gap: 0.75rem;
            align-items: center;
            transition: border-color 0.2s;
        }

        .cart-item:hover {
            border-color: rgba(92,13,12, 0.3);
        }

        .item-img {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: var(--bg-card2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            flex-shrink: 0;
            overflow: hidden;
        }

        .item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-info {
            flex: 1;
            min-width: 0;
        }

        .item-name {
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-price {
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .item-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            background: var(--bg-card2);
            border: 1px solid var(--border);
            border-radius: 50%;
            color: var(--text);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            border-color: var(--primary);
            color:var(--primary-light);
        }

        .qty-num {
            font-weight: 700;
            min-width: 24px;
            text-align: center;
            font-size: 0.85rem;
        }

        .item-subtotal {
            font-weight: 800;
            font-size: 0.9rem;
            color:var(--primary-light);
        }

        .remove-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            transition: color 0.2s;
            font-size: 0.85rem;
        }

        .remove-btn:hover {
            color: var(--danger);
        }

        /* Summary */
        .cart-summary {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.15rem;
        }

        .summary-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .summary-row.total {
            border-top: 1px solid var(--border);
            margin-top: 8px;
            padding-top: 10px;
            font-weight: 800;
            font-size: 1rem;
            color:var(--primary-light);
        }

        .summary-row .label {
            color: var(--text-muted);
        }

        .checkout-btn {
            width: 100%;
            background: var(--primary);
            color:#fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 12px;
            font-family: inherit;
            font-weight: 800;
            font-size: 0.95rem;
            cursor: pointer;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .checkout-btn:hover {
            background: var(--primary-dark);
        }

        .checkout-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
@endpush

@section('content')
    <div class="cart-page">
        <div class="page-header">
            <h1>Keranjang Belanja</h1>
            <p>Periksa pesanan Anda sebelum checkout</p>
        </div>

        @if(empty($cart['items']))
            <div class="cart-empty">
                <div class="cart-empty-icon"><i class="fas fa-shopping-basket"></i></div>
                <h2>Keranjang Kosong</h2>
                <p>Anda belum menambahkan item apapun ke keranjang</p>
                <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
                    <a href="{{ route('customer.menu', 'food') }}" class="btn btn-primary">
                        <i class="fas fa-utensils"></i> Lihat Makanan
                    </a>
                    <a href="{{ route('customer.menu', 'drink') }}" class="btn btn-outline">
                        <i class="fas fa-coffee"></i> Lihat Minuman
                    </a>
                </div>
            </div>
        @else
            <div class="cart-layout">
                <!-- Items -->
                <div class="cart-items" id="cart-items-container">
                    @foreach($cart['items'] as $menuId => $item)
                        <div class="cart-item" id="cart-item-{{ $menuId }}">
                            <div class="item-img">
                                @if($item['image'] && !str_contains($item['image'], 'placeholder'))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                @else
                                    <i class="fas fa-utensils"></i>
                                @endif
                            </div>
                            <div class="item-info">
                                <div class="item-name">{{ $item['name'] }}</div>
                                <div class="item-price">Rp {{ number_format($item['price'], 0, ',', '.') }} / item</div>
                                @if($item['notes'])
                                    <div style="font-size:0.78rem;color:var(--text-muted);margin-top:4px;font-style:italic">
                                        "{{ $item['notes'] }}"</div>
                                @endif
                                <div class="item-actions">
                                    <div class="qty-control">
                                        <button class="qty-btn" onclick="changeQty({{ $menuId }}, -1)"><i
                                                class="fas fa-minus"></i></button>
                                        <span class="qty-num" id="qty-{{ $menuId }}">{{ $item['quantity'] }}</span>
                                        <button class="qty-btn" onclick="changeQty({{ $menuId }}, 1)"><i
                                                class="fas fa-plus"></i></button>
                                    </div>
                                    <span class="item-subtotal" id="sub-{{ $menuId }}">Rp
                                        {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                    <button class="remove-btn" onclick="removeItem({{ $menuId }})" title="Hapus"><i
                                            class="fas fa-trash-alt"></i></button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Summary -->
                <div class="cart-summary">
                    <div class="summary-title"><i class="fas fa-clipboard-list"></i> Ringkasan Pesanan</div>
                    <div class="summary-row">
                        <span class="label">Subtotal</span>
                        <span id="summary-subtotal">Rp {{ number_format($cart['subtotal'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="label">PPN ({{ rtrim(rtrim(number_format($cart['tax_rate'] ?? 10, 2, '.', ''), '0'), '.') }}%)</span>
                        <span id="summary-tax">@include('partials.tax-value', ['amount' => $cart['tax'] ?? 0, 'waived' => $cart['tax_waived'] ?? 0])</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span
                            id="summary-total">{{ $cart['total'] ? 'Rp ' . number_format($cart['total'], 0, ',', '.') : 'Rp 0' }}</span>
                    </div>

                    <a href="{{ route('customer.checkout') }}" class="checkout-btn" id="checkout-btn">
                        <i class="fas fa-credit-card"></i> Lanjut ke Checkout
                    </a>
                    <a href="{{ route('customer.dashboard') }}"
                        style="display:block;text-align:center;margin-top:10px;color:var(--text-muted);font-size:0.85rem;text-decoration:none">
                        <i class="fas fa-arrow-left"></i> Tambah lagi
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        const prices = {};
        @foreach($cart['items'] ?? [] as $menuId => $item)
            prices[{{ $menuId }}] = {{ $item['price'] }};
        @endforeach

            function changeQty(menuId, delta) {
                const qtyEl = document.getElementById('qty-' + menuId);
                let qty = parseInt(qtyEl.textContent) + delta;
                if (qty < 0) qty = 0;

                fetch('{{ route('customer.cart.update') }}', {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify({ menu_id: menuId, quantity: qty }),
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success === false) { showToast(data.message || 'Stok tidak mencukupi', 'error'); return; }
                        if (qty === 0) {
                            document.getElementById('cart-item-' + menuId)?.remove();
                        } else {
                            qtyEl.textContent = qty;
                            const subtotal = prices[menuId] * qty;
                            document.getElementById('sub-' + menuId).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                        }
                        refreshSummary();
                    });
            }

        function removeItem(menuId) {
            fetch('{{ route('customer.cart.remove') }}', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: JSON.stringify({ menu_id: menuId }),
            })
                .then(r => r.json())
                .then(data => {
                    document.getElementById('cart-item-' + menuId)?.remove();
                    if (document.querySelectorAll('.cart-item').length === 0) {
                        location.reload();
                    }
                    refreshSummary();
                });
        }

        function refreshSummary() {
            fetch('{{ route('customer.cart.count') }}')
                .then(r => r.json())
                .then(data => {
                    const badge = document.getElementById('cart-count-badge');
                    badge.textContent = data.count;
                    badge.style.display = data.count > 0 ? 'flex' : 'none';
                    document.getElementById('cart-total-nav').textContent = data.total;
                });
            // Reload to recalculate totals accurately
            // (could also compute client-side for better UX)
            location.reload();
        }
    </script>
@endpush