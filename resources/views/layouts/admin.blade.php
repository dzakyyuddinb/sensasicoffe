<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#E62609">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Sensasi Coffe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #5C0D0C;
            --primary-dark:#3D0807;
            --primary-light: #FFE3DD;
            --bg: #E62609;
            --card: #B01D06;
            --card2: #8F1805;
            --text: #FFFFFF;
            --text-muted: #FFD2C8;
            --border: #F5705A;
            --success: #B9F6CA;
            --warning: #f59e0b;
            --danger: #FFE08A;
            --info: #3b82f6;
            --radius: 14px;
            --radius-sm: 10px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        html { background: #A31A06; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #A31A06;
            color: var(--text);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            justify-content: center;
        }

        /* Smartphone Admin Container */
        .admin-shell {
            width: 100%;
            max-width: 480px;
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

        /* Topbar */
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(122,16,4, 0.97);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 1rem;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--primary-light);
        }

        .admin-brand img {
            height: 30px;
            width: auto;
            object-fit: contain;
        }

        .admin-brand-text {
            font-size: 1rem;
            font-weight: 800;
            color: var(--primary-light);
        }

        .admin-role-pill {
            font-size: 0.6rem;
            background: var(--primary);
            color: #fff;
            padding: 2px 7px;
            border-radius: 4px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .admin-top-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .top-btn {
            width: 32px;
            height: 32px;
            background: var(--card2);
            border: 1px solid var(--border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            text-decoration: none;
            cursor: pointer;
            font-size: 0.85rem;
            position: relative;
            transition: all 0.2s;
        }
        .top-btn:hover { color: var(--primary-light); border-color: var(--primary); }

        .notif-dot {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 7px;
            height: 7px;
            background: var(--danger);
            border-radius: 50%;
            display: none;
        }

        /* Page Subheader */
        .page-header {
            padding: 0.75rem 1rem 0.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-title h1 { font-size: 1.15rem; font-weight: 800; }
        .page-title p { font-size: 0.74rem; color: var(--text-muted); margin-top: 1px; }

        /* Page Content */
        .page-content {
            flex: 1;
            padding: 0.85rem 1rem 70px;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        /* Bottom Tab Bar for Admin */
        .admin-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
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

        .admin-nav-item {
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
        .admin-nav-item i { font-size: 1.15rem; }
        .admin-nav-item.active { color: var(--primary-light); }
        .admin-nav-item.active i { transform: translateY(-2px); }

        .admin-nav-badge {
            position: absolute;
            top: 2px;
            right: calc(50% - 16px);
            background: var(--danger);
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

        /* Cards & Components */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1rem;
            margin-bottom: 0.85rem;
        }

        /* 2x2 Mobile Stat Grid */
        .stat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
            margin-bottom: 0.85rem;
        }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 0.75rem 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }
        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .stat-icon.gold { background: rgba(92,13,12,0.2); color: var(--primary-light); }
        .stat-icon.green { background: rgba(34,197,94,0.15); color: var(--success); }
        .stat-icon.red { background: rgba(239,68,68,0.15); color: var(--danger); }
        .stat-icon.blue { background: rgba(59,130,246,0.15); color: var(--info); }
        .stat-value { font-size: 1.15rem; font-weight: 800; line-height: 1.2; }
        .stat-label { font-size: 0.7rem; color: var(--text-muted); }

        /* Mobile Order Card */
        .order-card-item {
            background: var(--card2);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 0.85rem;
            margin-bottom: 0.65rem;
            text-decoration: none;
            color: inherit;
            display: block;
            transition: border-color 0.2s;
        }
        .order-card-item:hover { border-color: var(--primary); }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .badge-yellow { background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); }
        .badge-blue   { background: rgba(59,130,246,0.15); color: #60a5fa; border: 1px solid rgba(59,130,246,0.3); }
        .badge-purple { background: rgba(168,85,247,0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.3); }
        .badge-green  { background: rgba(34,197,94,0.15); color: #4ade80; border: 1px solid rgba(34,197,94,0.3); }
        .badge-red    { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
        .badge-gray   { background: rgba(255,255,255,0.08); color: var(--text-muted); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: transparent; color: var(--primary-light); border: 1.5px solid var(--primary); }
        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: #5C0D0C; color: white; }
        .btn-sm { padding: 5px 10px; font-size: 0.75rem; }

        /* Form elements */
        .form-control {
            width: 100%;
            background: var(--card2);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 8px 12px;
            color: var(--text);
            font-family: inherit;
            font-size: 0.85rem;
        }
        .form-control:focus { outline: none; border-color: var(--primary); }
        .form-group { margin-bottom: 0.85rem; }
        .form-label { display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 4px; }
        .form-hint { font-size: 0.72rem; color: var(--text-muted); margin-top: 3px; }
        .form-error { font-size: 0.74rem; color: var(--danger); margin-top: 3px; }

        /* Flash */
        .flash {
            padding: 8px 12px;
            border-radius: var(--radius-sm);
            margin-bottom: 0.85rem;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .flash-success { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.3); color: var(--success); }
        .flash-error   { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: var(--danger); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <!-- Smartphone Topbar -->
        <header class="admin-topbar">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <img src="/images/logo.png" alt="Sensasi Coffe"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                <span class="admin-brand-text" style="display:none">Sensasi Coffe</span>
                <span class="admin-role-pill">{{ auth()->user()->role ?? 'Kasir' }}</span>
            </a>

            <div class="admin-top-actions">
                @if(auth()->user()->isKasir())
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="top-btn" title="Pesanan Baru">
                        <i class="fas fa-bell"></i>
                        <span class="notif-dot" id="notif-dot"></span>
                    </a>
                @else
                    <a href="{{ route('admin.settings') }}" class="top-btn" title="Pengaturan PPN & QR Meja">
                        <i class="fas fa-gear"></i>
                    </a>
                @endif
                <a href="{{ route('admin.account') }}" class="top-btn" title="Akun & Ganti Password">
                    <i class="fas fa-user-shield"></i>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="top-btn" title="Keluar / Logout" onclick="return confirm('Keluar dari sesi {{ auth()->user()->isAdmin() ? 'admin' : 'kasir' }}?')">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- Subheader -->
        <div class="page-header">
            <div class="page-title">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <p>@yield('page-subtitle', '')</p>
            </div>
            <div>
                @yield('page-actions')
            </div>
        </div>

        <!-- Content -->
        <div class="page-content">
            @if(session('success'))
                <div class="flash flash-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash flash-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>

        <!-- Mobile Bottom Nav (terpisah tegas antara Admin dan Kasir) -->
        <nav class="admin-bottom-nav">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            @if(auth()->user()->isAdmin())
                @php($__pendingCashiers = \App\Models\User::where('role', 'kasir')->where('approval_status', 'pending')->count())
                <a href="{{ route('admin.menus.index') }}" class="admin-nav-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                    <i class="fas fa-utensils"></i>
                    <span>Menu</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('admin.cashiers.index') }}" class="admin-nav-item {{ request()->routeIs('admin.cashiers.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Kasir</span>
                    @if($__pendingCashiers > 0)
                        <span class="admin-nav-badge" style="background:#5C0D0C">{{ $__pendingCashiers }}</span>
                    @endif
                </a>
            @else
                <a href="{{ route('admin.orders.index') }}" class="admin-nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i>
                    <span>Pesanan</span>
                    <span class="admin-nav-badge" id="bottom-pending-badge" style="display:none">0</span>
                </a>
                <a href="{{ route('admin.account') }}" class="admin-nav-item {{ request()->routeIs('admin.account*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i>
                    <span>Akun</span>
                </a>
            @endif
        </nav>
    </div>

    <script>
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
    </script>

    @if(auth()->user()->isKasir())
    <script>
        let sinceTs = null;

        function pollNewOrders() {
            fetch(`{{ route('admin.poll.orders') }}?since=${sinceTs ?? ''}`)
                .then(r => r.json())
                .then(data => {
                    const dot = document.getElementById('notif-dot');
                    const badge = document.getElementById('bottom-pending-badge');

                    if (data.pending_count > 0) {
                        if (dot) dot.style.display = 'block';
                        if (badge) {
                            badge.textContent = data.pending_count;
                            badge.style.display = 'flex';
                        }
                    } else {
                        if (dot) dot.style.display = 'none';
                        if (badge) badge.style.display = 'none';
                    }

                    if (data.new_orders && data.new_orders.length > 0) {
                        data.new_orders.forEach(order => {
                            showAdminToast(`Pesanan baru: ${order.customer_name} (Meja ${order.table_number}) - ${order.payment}`);
                        });
                        playBeep();
                    }
                    sinceTs = data.server_time;
                })
                .catch(() => {});
        }

        function playBeep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const o = ctx.createOscillator(); const g = ctx.createGain();
                o.connect(g); g.connect(ctx.destination); o.frequency.value = 880; g.gain.value = 0.08;
                o.start(); setTimeout(() => { o.stop(); ctx.close(); }, 250);
            } catch (e) {}
        }

        function showAdminToast(message) {
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;top:62px;left:50%;transform:translateX(-50%);z-index:9999;background:#B01D06;border:1.5px solid #5C0D0C;color:#FFFFFF;padding:10px 14px;border-radius:10px;font-size:0.8rem;font-weight:600;width:calc(100% - 2rem);max-width:440px;box-shadow:0 8px 30px rgba(0,0,0,0.6);display:flex;align-items:center;gap:8px';
            toast.innerHTML = `<i class="fas fa-bell" style="color:#FFE3DD"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 4000);
        }

        pollNewOrders();
        setInterval(pollNewOrders, 5000);
    </script>
    @endif
    @stack('scripts')
</body>
</html>
