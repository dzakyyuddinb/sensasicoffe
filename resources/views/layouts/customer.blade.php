<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#E62609">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sensasi Coffe') | Pesan Makanan &amp; Minuman</title>
    <meta name="description" content="@yield('description', 'Pesan makanan dan minuman favorit Anda langsung dari meja')">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #5C0D0C;
            --primary-dark:#3D0807;
            --primary-light: #FFE3DD;
            --secondary: #1A0505;
            --accent: #5C0D0C;
            --bg: #E62609;
            --bg-card: #B01D06;
            --bg-card2: #8F1805;
            --text: #FFFFFF;
            --text-muted: #FFD2C8;
            --border: #F5705A;
            --success: #B9F6CA;
            --warning: #f59e0b;
            --danger: #FFE08A;
            --radius: 16px;
            --radius-sm: 10px;
            --shadow: 0 8px 32px rgba(0,0,0,0.5);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        html {
            background: #A31A06;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #A31A06;
            color: var(--text);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            justify-content: center;
        }

        /* Smartphone App Container */
        .app-shell {
            width: 100%;
            max-width: 460px;
            min-height: 100vh;
            min-height: 100dvh;
            background: linear-gradient(180deg, #E62609 0%, #C21F07 100%);
            display: flex;
            flex-direction: column;
            position: relative;
            box-shadow: 0 0 60px rgba(0,0,0,0.8);
            border-left: 1px solid rgba(255,255,255,0.05);
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        /* Top Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(122,16,4, 0.97);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 1rem;
            height: 52px;
            display: flex;
            align-items: center;
        }

        .navbar-inner {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .navbar-brand img {
            height: 34px;
            width: auto;
            object-fit: contain;
        }

        .navbar-brand .brand-text {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--primary-light);
        }

        .navbar-actions { display: flex; align-items: center; gap: 8px; }

        .cart-btn {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: var(--primary);
            color: #fff;
            border: 1px solid rgba(255, 227, 221, 0.3);
            border-radius: 12px;
            padding: 0;
            font-weight: 700;
            font-family: inherit;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .cart-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #FFFFFF;
            color: #E62609;
            border: 1.5px solid #5C0D0C;
            border-radius: 50%;
            min-width: 19px;
            height: 19px;
            padding: 0 4px;
            font-size: 0.65rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Flash Messages & Toasts — solid high-contrast colors */
        .flash {
            padding: 11px 14px;
            border-radius: var(--radius-sm);
            margin: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 0.84rem;
            font-weight: 700;
            box-shadow: 0 6px 20px rgba(0,0,0,0.35);
        }
        .flash-success { background: #15803D; border: 1.5px solid #166534; color: #FFFFFF; }
        .flash-error   { background: #991B1B; border: 1.5px solid #7F1D1D; color: #FFFFFF; }
        .flash-warning { background: #B45309; border: 1.5px solid #92400E; color: #FFFFFF; }

        .app-toast {
            position: fixed;
            top: 60px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: calc(100% - 2rem);
            max-width: 428px;
            margin: 0;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.84rem;
            font-weight: 700;
            box-shadow: 0 10px 28px rgba(0,0,0,0.45);
            display: flex;
            align-items: center;
            gap: 9px;
            pointer-events: auto;
            animation: toastDropDown 0.25s ease-out;
        }
        @keyframes toastDropDown {
            from { opacity: 0; transform: translate(-50%, -26px); }
            to   { opacity: 1; transform: translate(-50%, 0); }
        }

        /* Main View */
        main {
            flex: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            padding-bottom: 60px; /* Space for Bottom Tab Bar */
        }

        .no-bottom-nav main {
            padding-bottom: 0;
        }

        /* Bottom Tab Bar for Smartphone */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 460px;
            height: 58px;
            background: rgba(122,16,4, 0.97);
            backdrop-filter: blur(20px);
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 90;
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        .bottom-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.68rem;
            font-weight: 600;
            transition: all 0.2s;
            position: relative;
            padding: 6px 0;
        }

        .bottom-nav-item i {
            font-size: 1.15rem;
            transition: transform 0.2s;
        }

        .bottom-nav-item.active {
            color: var(--primary-light);
        }

        .bottom-nav-item.active i {
            transform: translateY(-2px);
        }

        .bottom-nav-badge {
            position: absolute;
            top: 2px;
            right: calc(50% - 18px);
            background: var(--accent);
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 0.6rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Generic Utilities */
        .text-primary { color: var(--primary-light); }
        .text-muted { color: var(--text-muted); }
        .text-success { color: var(--success); }
        .text-danger { color: var(--danger); }
        .text-warning { color: var(--warning); }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: transparent; color: var(--primary-light); border: 1.5px solid var(--primary); }
        .btn-outline:hover { background: var(--primary); color: #fff; }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
        }

        .animate-slide { animation: slideIn 0.3s ease; }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    @stack('styles')
</head>
<body class="@yield('body_class')">
    <div class="app-shell">
        <nav class="navbar">
            <div class="navbar-inner">
                <a href="{{ route('customer.dashboard') }}" class="navbar-brand">
                    <img src="/images/logo.png" alt="Sensasi Coffe"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <span class="brand-text" style="display:none">
                        <i class="fas fa-mug-hot" style="color:var(--primary)"></i>
                        Sensasi Coffe
                    </span>
                </a>
                <div class="navbar-actions">
                    <a href="{{ route('customer.cart.index') }}" class="cart-btn" id="cart-btn" title="Keranjang Belanja">
                        <i class="fas fa-shopping-basket"></i>
                        <span class="cart-badge" id="cart-count-badge" style="display:none">0</span>
                    </a>
                </div>
            </div>
        </nav>

        @if(session('success'))
            <div class="flash flash-success animate-slide">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flash flash-error animate-slide">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <main class="@yield('main_class')">
            @yield('content')
        </main>

        @if(!View::hasSection('no_bottom_nav'))
            <nav class="bottom-nav">
                <a href="{{ route('customer.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('customer.menu', 'food') }}" class="bottom-nav-item {{ request()->is('menu/food*') ? 'active' : '' }}">
                    <i class="fas fa-utensils"></i>
                    <span>Makanan</span>
                </a>
                <a href="{{ route('customer.menu', 'drink') }}" class="bottom-nav-item {{ request()->is('menu/drink*') ? 'active' : '' }}">
                    <i class="fas fa-mug-hot"></i>
                    <span>Minuman</span>
                </a>
                <a href="{{ route('customer.cart.index') }}" class="bottom-nav-item {{ request()->routeIs('customer.cart.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-basket"></i>
                    <span>Keranjang</span>
                    <span class="bottom-nav-badge" id="tab-cart-badge" style="display:none">0</span>
                </a>
                <a href="{{ route('customer.orders.index') }}" class="bottom-nav-item {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i>
                    <span>Pesanan</span>
                    @if(!empty(session('recent_orders')))
                        <span class="bottom-nav-badge" style="background:var(--primary)">{{ count(session('recent_orders')) }}</span>
                    @endif
                </a>
            </nav>
        @endif
    </div>

    <script>
        function updateCartUI() {
            fetch('{{ route('customer.cart.count') }}')
                .then(r => r.json())
                .then(data => {
                    const badge = document.getElementById('cart-count-badge');
                    const tabBadge = document.getElementById('tab-cart-badge');
                    if (data.count > 0) {
                        if (badge) { badge.textContent = data.count; badge.style.display = 'flex'; }
                        if (tabBadge) { tabBadge.textContent = data.count; tabBadge.style.display = 'flex'; }
                    } else {
                        if (badge) badge.style.display = 'none';
                        if (tabBadge) tabBadge.style.display = 'none';
                    }
                })
                .catch(() => {});
        }
        updateCartUI();

        let activeToastTimer = null;
        function showToast(message, type = 'success') {
            document.querySelectorAll('.app-toast').forEach(el => el.remove());
            if (activeToastTimer) clearTimeout(activeToastTimer);

            const icons = {
                success: 'check-circle',
                error: 'exclamation-circle',
                warning: 'exclamation-triangle',
            };
            const safeType = icons[type] ? type : 'success';
            const toast = document.createElement('div');
            toast.className = 'app-toast flash-' + safeType;
            toast.setAttribute('role', 'status');
            toast.innerHTML = `<i class="fas fa-${icons[safeType]}" style="font-size:1rem;flex-shrink:0"></i><span>${message}</span>`;
            toast.addEventListener('click', () => toast.remove());
            document.body.appendChild(toast);
            activeToastTimer = setTimeout(() => toast.remove(), 2500);
        }

        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

        // Auto-hilang flash notifikasi setelah 3 detik
        document.querySelectorAll('.app-shell > .flash').forEach(flashEl => {
            const hideFlash = () => {
                flashEl.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                flashEl.style.opacity = '0';
                flashEl.style.transform = 'translateY(-10px)';
                setTimeout(() => flashEl.remove(), 300);
            };
            flashEl.style.cursor = 'pointer';
            flashEl.addEventListener('click', hideFlash);
            setTimeout(hideFlash, 3000);
        });
    </script>

    @stack('scripts')
</body>
</html>
