@extends('layouts.customer')

@section('title', $title . ' - Sensasi Coffe')

@push('styles')
<style>
    .menu-header {
        background: linear-gradient(180deg, rgba(92,13,12,0.1) 0%, transparent 100%);
        border-bottom: 1px solid var(--border);
        padding: 0.75rem 1rem 0;
    }

    .breadcrumb { display: flex; align-items: center; gap: 7px; font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem; }
    .breadcrumb a { color: var(--text-muted); text-decoration: none; }
    .breadcrumb a:hover { color: var(--primary-light); }

    .menu-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.2rem;
    }

    .menu-page-title {
        font-size: 1.3rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .menu-page-title i { color: var(--primary-light); font-size: 1.1rem; }

    .switch-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--bg-card);
        border: 1px solid var(--border);
        color: var(--text);
        padding: 5px 11px;
        border-radius: 50px;
        text-decoration: none;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .menu-subtitle { color: var(--text-muted); margin-bottom: 0.6rem; font-size: 0.75rem; }

    /* Search */
    .search-bar { display: flex; gap: 8px; margin-bottom: 0.6rem; }
    .search-wrap { position: relative; flex: 1; }
    .search-wrap i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.8rem; }
    .search-input {
        width: 100%;
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: 50px;
        padding: 8px 16px 8px 36px;
        color: var(--text);
        font-family: inherit;
        font-size: 0.82rem;
        outline: none;
        transition: border-color 0.2s;
    }
    .search-input:focus { border-color: var(--primary); }

    /* Category tabs */
    .category-tabs {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding-bottom: 0;
        scrollbar-width: none;
    }
    .category-tabs::-webkit-scrollbar { display: none; }
    .cat-tab {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 7px 14px;
        border-radius: 10px 10px 0 0;
        border: 1px solid transparent;
        border-bottom: none;
        cursor: pointer;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-muted);
        background: transparent;
        font-family: inherit;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .cat-tab:hover { color: var(--text); background: rgba(255,255,255,0.04); }
    .cat-tab.active {
        background: var(--bg-card);
        border-color: var(--border);
        color: var(--primary-light);
    }

    /* Main content — beri ruang ekstra bawah agar kartu paling bawah tidak tertutup tombol Lihat Keranjang */
    .menu-body {
        padding: 0.85rem 0.85rem 5.75rem;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* Section */
    .section-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 0.75rem;
    }
    .section-icon { font-size: 1rem; color: var(--primary-light); }
    .section-title { font-size: 0.95rem; font-weight: 700; }
    .section-count {
        font-size: 0.72rem;
        color: var(--text-muted);
        background: var(--bg-card);
        padding: 2px 8px;
        border-radius: 50px;
        border: 1px solid var(--border);
    }

    /* Menu Grid — strict 2 column */
    .menu-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.6rem;
    }

    .menu-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.25s ease;
        position: relative;
    }
    .menu-card:hover {
        border-color: rgba(92,13,12,0.5);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.3);
    }

    .menu-card-img {
        width: 100%;
        aspect-ratio: 1/1;
        object-fit: cover;
        background: var(--bg-card2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: var(--text-muted);
    }

    .menu-card-body { padding: 0.55rem 0.65rem 0.6rem; }
    .menu-card-name { font-weight: 700; font-size: 0.8rem; margin-bottom: 2px; line-height: 1.25; }
    .menu-card-desc {
        font-size: 0.7rem;
        color: var(--text-muted);
        line-height: 1.4;
        margin-bottom: 0.4rem;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Stock badge */
    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 0.65rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 0.35rem;
    }
    .stock-badge i { font-size: 0.6rem; }
    .stock-low { color: #f59e0b; }
    .stock-out { color: var(--danger); }

    .menu-card-footer { display: flex; align-items: center; justify-content: space-between; gap: 4px; }
    .menu-price { font-weight: 800; font-size: 0.82rem; color: var(--primary-light); }

    .add-btn {
        width: 30px;
        height: 30px;
        background: var(--primary);
        border: none;
        border-radius: 50%;
        color: #fff;
        font-size: 0.85rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        flex-shrink: 0;
    }
    .add-btn:hover { background: var(--primary-dark); transform: scale(1.1); }
    .add-btn.in-cart { background: var(--success); }

    .qty-control { display: none; align-items: center; gap: 3px; }
    .qty-control.show { display: flex; }
    .qty-btn {
        width: 24px;
        height: 24px;
        background: var(--bg-card2);
        border: 1px solid var(--border);
        border-radius: 50%;
        color: var(--text);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        transition: all 0.2s;
    }
    .qty-btn:hover { border-color: var(--primary); color: var(--primary-light); }
    .qty-num { font-weight: 700; min-width: 20px; text-align: center; font-size: 0.82rem; }

    .unavailable-badge {
        position: absolute;
        top: 7px;
        right: 7px;
        background: rgba(239,68,68,0.85);
        color: white;
        font-size: 0.62rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 50px;
    }

    .featured-badge {
        position: absolute;
        top: 7px;
        left: 7px;
        background: rgba(92,13,12,0.9);
        color: #fff;
        font-size: 0.62rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 3px;
    }

    /* Empty state */
    .empty-state { text-align: center; padding: 2rem; color: var(--text-muted); }
    .empty-state i { font-size: 2.5rem; margin-bottom: 0.75rem; opacity: 0.4; display: block; }

    /* Floating cart CTA */
    .floating-cart {
        position: fixed;
        bottom: 68px;
        left: 50%;
        transform: translateX(-50%) translateY(100px);
        background: var(--primary);
        color: #fff;
        padding: 11px 22px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        box-shadow: 0 6px 24px rgba(92,13,12,0.5);
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        z-index: 50;
        width: calc(100% - 2rem);
        max-width: 380px;
        justify-content: space-between;
    }
    .floating-cart.visible { transform: translateX(-50%) translateY(0); }
    .floating-cart:hover { background: var(--primary-dark); }

    /* Placeholder bila menu tanpa foto: latar terang + ikon merah tua */
    .menu-card-img { background: #FFE3DD; color: #5C0D0C; }
</style>
@endpush

@section('content')
<div class="menu-header">
    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}"><i class="fas fa-home"></i> Beranda</a>
        <i class="fas fa-chevron-right" style="font-size:0.65rem"></i>
        <span>{{ $title }}</span>
        @if(session('table_number'))
            <span style="margin-left:auto;background:rgba(92,13,12,0.7);color:#FFE3DD;padding:2px 8px;border-radius:50px;font-weight:700;font-size:0.7rem">
                <i class="fas fa-chair"></i> Meja {{ session('table_number') }}
            </span>
        @endif
    </div>

    <div class="menu-page-header">
        <h1 class="menu-page-title">
            <i class="fas fa-{{ $type === 'food' ? 'utensils' : 'mug-hot' }}"></i>
            {{ $title }}
        </h1>
        <a href="{{ route('customer.menu', $type === 'food' ? 'drink' : 'food') }}" class="switch-btn">
            <i class="fas fa-{{ $type === 'food' ? 'mug-hot' : 'utensils' }}"></i>
            {{ $type === 'food' ? 'Minuman' : 'Makanan' }}
            <i class="fas fa-arrow-right" style="font-size:0.6rem"></i>
        </a>
    </div>
    <p class="menu-subtitle">{{ $allMenus->count() }} item tersedia untuk Anda</p>

    <div class="search-bar">
        <div class="search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" class="search-input" id="menuSearch" placeholder="Cari menu...">
        </div>
    </div>

    <div class="category-tabs">
        <button class="cat-tab active" data-cat="all">
            <i class="fas fa-th-large" style="font-size:0.75rem"></i> Semua
        </button>
        @foreach($categories as $cat)
            <button class="cat-tab" data-cat="{{ $cat->id }}">
                <i class="fas fa-{{ $type === 'food' ? 'utensils' : 'mug-hot' }}" style="font-size:0.72rem"></i>
                {{ $cat->name }}
            </button>
        @endforeach
    </div>
</div>

<div class="menu-body">
    @forelse($categories as $category)
        <div class="menu-section" data-section="{{ $category->id }}">
            <div class="section-header">
                <i class="fas fa-{{ $type === 'food' ? 'utensils' : 'mug-hot' }} section-icon"></i>
                <h2 class="section-title">{{ $category->name }}</h2>
                <span class="section-count">{{ $category->menus->count() }} item</span>
            </div>

            @if($category->menus->count() > 0)
                <div class="menu-grid">
                    @foreach($category->menus as $menu)
                        <div class="menu-card" data-name="{{ strtolower($menu->name) }}" data-cat="{{ $menu->category_id }}">
                            @if($menu->is_featured)
                                <div class="featured-badge">
                                    <i class="fas fa-star" style="font-size:0.55rem"></i> Favorit
                                </div>
                            @endif
                            @if(!$menu->is_available)
                                <div class="unavailable-badge">Habis</div>
                            @endif

                            <div class="menu-card-img">
                                @if($menu->image)
                                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <i class="fas fa-{{ $type === 'food' ? 'utensils' : 'mug-hot' }}"></i>
                                @endif
                            </div>

                            <div class="menu-card-body">
                                <div class="menu-card-name">{{ $menu->name }}</div>
                                <div class="menu-card-desc">{{ $menu->description }}</div>

                                {{-- Stock badge --}}
                                @if($menu->stock > 0)
                                    <div class="stock-badge {{ $menu->stock <= 5 ? 'stock-low' : '' }}">
                                        <i class="fas fa-box"></i>
                                        {{ $menu->stock }} {{ $menu->stock_unit_label }}
                                    </div>
                                @else
                                    <div class="stock-badge stock-out">
                                        <i class="fas fa-times-circle"></i> Stok habis
                                    </div>
                                @endif

                                <div class="menu-card-footer">
                                    <div class="menu-price">{{ $menu->formatted_price }}</div>
                                    @if($menu->is_available && $menu->stock > 0)
                                        <div class="cart-control-{{ $menu->id }}">
                                            <button class="add-btn" onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}')" title="Tambah ke keranjang">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    @else
                                        <span style="font-size:0.68rem;color:var(--danger);font-weight:700">Habis</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><p>Belum ada menu di kategori ini</p></div>
            @endif
        </div>
    @empty
        <div class="empty-state">
            <i class="fas fa-utensils"></i>
            <p>Belum ada menu tersedia</p>
        </div>
    @endforelse
</div>

<!-- Floating cart CTA -->
<a href="{{ route('customer.cart.index') }}" class="floating-cart" id="floating-cart">
    <span style="display:flex;align-items:center;gap:7px">
        <i class="fas fa-shopping-basket"></i>
        <span>Lihat Keranjang</span>
    </span>
    <span id="floating-count" style="background:rgba(0,0,0,0.25);padding:2px 10px;border-radius:50px;font-size:0.8rem">0</span>
</a>
@endsection

@push('scripts')
<script>
    // Cart state from session
    const cartItems = {};

    function addToCart(menuId, menuName) {
        fetch('{{ route('customer.cart.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify({ menu_id: menuId, quantity: 1 }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                cartItems[menuId] = (cartItems[menuId] || 0) + 1;
                updateCartControl(menuId);
                updateCartUI(data.cart_count, data.cart_total);
                showToast(data.message);
            } else {
                showToast(data.message || 'Gagal menambah item', 'error');
            }
        })
        .catch(() => showToast('Gagal menambah item', 'error'));
    }

    function updateQty(menuId, delta) {
        const newQty = Math.max(0, (cartItems[menuId] || 0) + delta);
        cartItems[menuId] = newQty;

        fetch('{{ route('customer.cart.update') }}', {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
            body: JSON.stringify({ menu_id: menuId, quantity: newQty }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success === false) { cartItems[menuId] = Math.max(0, newQty - delta); showToast(data.message || 'Stok tidak mencukupi', 'error'); }
            updateCartControl(menuId);
            updateCartUI(data.cart_count, data.cart_total);
        });
    }

    function updateCartControl(menuId) {
        const qty = cartItems[menuId] || 0;
        const container = document.querySelector('.cart-control-' + menuId);
        if (!container) return;

        if (qty === 0) {
            container.innerHTML = `<button class="add-btn" onclick="addToCart(${menuId})" title="Tambah"><i class="fas fa-plus"></i></button>`;
        } else {
            container.innerHTML = `
                <div class="qty-control show">
                    <button class="qty-btn" onclick="updateQty(${menuId}, -1)"><i class="fas fa-minus"></i></button>
                    <span class="qty-num">${qty}</span>
                    <button class="qty-btn" onclick="updateQty(${menuId}, 1)"><i class="fas fa-plus"></i></button>
                </div>`;
        }
    }

    function updateCartUI(count, total) {
        const badge = document.getElementById('cart-count-badge');
        const tabBadge = document.getElementById('tab-cart-badge');
        const floating = document.getElementById('floating-cart');
        const floatCount = document.getElementById('floating-count');

        if (count > 0) {
            if (badge) { badge.textContent = count; badge.style.display = 'flex'; }
            if (tabBadge) { tabBadge.textContent = count; tabBadge.style.display = 'flex'; }
            if (floating) floating.classList.add('visible');
            if (floatCount) floatCount.textContent = count;
        } else {
            if (badge) badge.style.display = 'none';
            if (tabBadge) tabBadge.style.display = 'none';
            if (floating) floating.classList.remove('visible');
        }
    }

    // Category filter tabs
    document.querySelectorAll('.cat-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const catId = tab.dataset.cat;

            document.querySelectorAll('.menu-card').forEach(card => {
                card.style.display = (catId === 'all' || card.dataset.cat === catId) ? '' : 'none';
            });

            document.querySelectorAll('.menu-section').forEach(sec => {
                sec.style.display = (catId === 'all' || sec.dataset.section === catId) ? '' : 'none';
            });
        });
    });

    // Search
    document.getElementById('menuSearch').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.menu-card').forEach(card => {
            card.style.display = card.dataset.name.includes(q) ? '' : 'none';
        });
    });

    // Init cart count
    fetch('{{ route('customer.cart.count') }}').then(r => r.json()).then(data => {
        updateCartUI(data.count, data.total);
    });
</script>
@endpush
