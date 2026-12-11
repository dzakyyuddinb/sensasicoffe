<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#E62609">
    <link rel="manifest" href="/manifest.json">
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

        /* Badges — solid high-contrast colors */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.1px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.22);
        }
        .badge-yellow { background: #FACC15; color: #1C1917; border: 1px solid #CA8A04; }
        .badge-blue   { background: #2563EB; color: #FFFFFF; border: 1px solid #1D4ED8; }
        .badge-orange { background: #7C3AED; color: #FFFFFF; border: 1px solid #6D28D9; }
        .badge-purple { background: #7C3AED; color: #FFFFFF; border: 1px solid #6D28D9; }
        .badge-green  { background: #15803D; color: #FFFFFF; border: 1px solid #166534; }
        .badge-red    { background: #7F1D1D; color: #FFFFFF; border: 1px solid #FCA5A5; }
        .badge-gray   { background: #334155; color: #FFFFFF; border: 1px solid #475569; }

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
        .btn-primary { background: var(--primary); color: #fff; border: 1.5px solid rgba(255,227,221,0.3); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: #7A1404; color: #FFFFFF; border: 1.5px solid #FFE3DD; }
        .btn-outline:hover { background: var(--primary); color: #FFFFFF; }
        .btn-success { background: #15803D; color: #FFFFFF; border: 1.5px solid #166534; box-shadow: 0 4px 12px rgba(0,0,0,0.28); }
        .btn-success:hover { background: #166534; }
        .btn-danger { background: #7F1D1D; color: #FFFFFF; border: 1.5px solid #FCA5A5; }
        .btn-danger:hover { background: #991B1B; }
        .btn-sm { padding: 5px 10px; font-size: 0.75rem; }

        /* Cashier Order Action Step Buttons — bold solid contrast */
        .order-step-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
        }
        .action-step-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 9px 4px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.68rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.18s ease;
            background: #FFFFFF;
            color: #5C0D0C;
            border: 1.5px solid #FFE3DD;
            box-shadow: 0 3px 10px rgba(0,0,0,0.25);
        }
        .action-step-btn:hover:not(:disabled) {
            background: #FFE3DD;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(0,0,0,0.32);
        }
        .action-step-btn.is-current {
            background: #15803D;
            color: #FFFFFF;
            border: 2px solid #86EFAC;
            cursor: default;
            box-shadow: 0 4px 14px rgba(0,0,0,0.35);
        }
        .action-step-btn.is-passed {
            background: #166534;
            color: #DCFCE7;
            border: 1.5px solid #4ADE80;
            box-shadow: 0 2px 6px rgba(0,0,0,0.22);
        }
        .action-step-btn.compact {
            padding: 7px 2px;
            font-size: 0.64rem;
            border-radius: 8px;
        }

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

        /* Flash & Toasts — solid high-contrast colors */
        .flash {
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            margin-bottom: 0.85rem;
            font-size: 0.82rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.32);
            cursor: pointer;
            transition: opacity 0.3s ease, transform 0.3s ease, max-height 0.3s ease, margin 0.3s ease, padding 0.3s ease;
            animation: flashDropDown 0.25s ease-out;
        }
        @keyframes flashDropDown {
            from { opacity: 0; transform: translateY(-14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .flash.is-hiding {
            opacity: 0;
            transform: translateY(-10px);
            max-height: 0;
            margin-bottom: 0;
            padding-top: 0;
            padding-bottom: 0;
            border-width: 0;
            overflow: hidden;
        }
        .flash-success { background: #15803D; border: 1.5px solid #166534; color: #FFFFFF; }
        .flash-error   { background: #991B1B; border: 1.5px solid #7F1D1D; color: #FFFFFF; }
        .flash-warning { background: #B45309; border: 1.5px solid #92400E; color: #FFFFFF; }

        .admin-toast {
            position: fixed;
            top: 62px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: calc(100% - 2rem);
            max-width: 440px;
            padding: 12px 15px;
            border-radius: 12px;
            font-size: 0.83rem;
            font-weight: 700;
            box-shadow: 0 10px 28px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            cursor: pointer;
            animation: adminToastSlide 0.25s ease;
        }
        @keyframes adminToastSlide {
            from { opacity: 0; transform: translate(-50%, -26px); }
            to   { opacity: 1; transform: translate(-50%, 0); }
        }

        .audio-unlock-banner {
            width: 100%;
            background: #B45309;
            color: #FFFFFF;
            border: none;
            border-bottom: 1.5px solid #92400E;
            padding: 8px 14px;
            font-family: inherit;
            font-size: 0.76rem;
            font-weight: 700;
            display: none;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            text-align: center;
        }
        .audio-unlock-banner:hover { background: #92400E; }

        .fcm-enable-banner {
            width: 100%;
            background: #1D4ED8;
            color: #FFFFFF;
            border: none;
            border-bottom: 1.5px solid #1E40AF;
            padding: 8px 14px;
            font-family: inherit;
            font-size: 0.75rem;
            font-weight: 700;
            display: none;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            text-align: center;
        }
        .fcm-enable-banner:hover { background: #1E40AF; }

        .top-btn.sound-active {
            background: #15803D;
            border-color: #166534;
            color: #FFFFFF;
        }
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
                <span class="admin-role-pill">{{ auth()->user()->panel_label }}</span>
            </a>

            <div class="admin-top-actions">
                @if(auth()->user()->isKasir())
                    <button type="button" class="top-btn" id="sound-test-btn" onclick="testNotifSound()" title="Tes & Aktifkan Suara Notifikasi">
                        <i class="fas fa-volume-up" id="sound-test-icon"></i>
                    </button>
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="top-btn" title="Pesanan Baru">
                        <i class="fas fa-bell"></i>
                        <span class="notif-dot" id="notif-dot"></span>
                    </a>
                @else
                    <a href="{{ route('admin.settings') }}" class="top-btn" title="Pengaturan QRIS & Sistem">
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

        @if(auth()->user()->isKasir())
            <audio id="kasir-bell-audio" src="/sounds/order-bell.wav" preload="auto" playsinline style="display:none"></audio>
            <button type="button" id="audio-unlock-banner" class="audio-unlock-banner" onclick="testNotifSound()">
                <i class="fas fa-volume-mute"></i>
                <span>Suara notifikasi belum aktif — ketuk di sini untuk mengaktifkan</span>
            </button>
            @if(\App\Services\FcmService::isWebPushConfigured())
                <button type="button" id="fcm-enable-banner" class="fcm-enable-banner" onclick="enablePushNotifications()">
                    <i class="fas fa-bell"></i>
                    <span>Aktifkan Push Notifikasi HP (tetap bunyi saat layar mati)</span>
                </button>
            @endif
        @endif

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
                @php($__pendingCashiers = \App\Models\User::manageableBy(auth()->user())->where('approval_status', 'pending')->count())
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
                    <span>{{ auth()->user()->isSuperAdmin() ? 'Akun' : 'Kasir' }}</span>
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

        let activeAdminToastTimer = null;
        function showAdminToast(message, type = 'success', linkUrl = null) {
            document.querySelectorAll('.admin-toast').forEach(el => el.remove());
            if (activeAdminToastTimer) clearTimeout(activeAdminToastTimer);

            const icons = {
                success: 'bell',
                error: 'exclamation-circle',
                warning: 'exclamation-triangle',
            };
            const safeType = icons[type] ? type : 'success';
            const el = document.createElement(linkUrl ? 'a' : 'div');
            if (linkUrl) el.href = linkUrl;
            el.className = 'admin-toast flash-' + safeType;
            el.innerHTML = `<i class="fas fa-${icons[safeType]}" style="font-size:1rem;flex-shrink:0"></i><span style="flex:1">${message}</span>${linkUrl ? '<i class="fas fa-arrow-right" style="font-size:0.78rem;opacity:0.9"></i>' : ''}`;
            if (!linkUrl) el.addEventListener('click', () => el.remove());
            document.body.appendChild(el);
            activeAdminToastTimer = setTimeout(() => el.remove(), linkUrl ? 4500 : 3000);
        }

        // Auto-hilang flash notifikasi (mis. "Status pesanan berhasil diperbarui") setelah 3 detik
        document.querySelectorAll('.page-content > .flash').forEach(flashEl => {
            const hideFlash = () => {
                if (flashEl.classList.contains('is-hiding')) return;
                flashEl.classList.add('is-hiding');
                setTimeout(() => flashEl.remove(), 320);
            };
            flashEl.addEventListener('click', hideFlash);
            setTimeout(hideFlash, 3000);
        });
    </script>

    @if(auth()->user()->isKasir())
    @include('admin.partials.qr-scanner-modal')
    <script>
        let sinceTs = null;
        const seenOrderIds = new Set();
        let notifAudioCtx = null;
        let bellUnlocked = false;
        const originalDocTitle = document.title;
        let titleBlinkTimer = null;

        function getBellAudio() {
            return document.getElementById('kasir-bell-audio');
        }

        function updateAudioStatusUI() {
            const banner = document.getElementById('audio-unlock-banner');
            const btn = document.getElementById('sound-test-btn');
            const icon = document.getElementById('sound-test-icon');
            if (banner) banner.style.display = bellUnlocked ? 'none' : 'flex';
            if (btn) btn.classList.toggle('sound-active', bellUnlocked);
            if (icon) icon.className = bellUnlocked ? 'fas fa-volume-up' : 'fas fa-volume-mute';
        }

        function playWebAudioFallbackSync() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return false;
                if (!notifAudioCtx) notifAudioCtx = new AudioCtx();
                if (notifAudioCtx.state === 'suspended') {
                    notifAudioCtx.resume().catch(() => {});
                }
                const ctx = notifAudioCtx;
                const notes = [
                    [0.00, 0.25, 1046.5],
                    [0.14, 0.28, 1318.5],
                    [0.48, 0.25, 1046.5],
                    [0.62, 0.35, 1568.0],
                ];
                notes.forEach(([offset, dur, freq]) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + offset);
                    gain.gain.setValueAtTime(0.001, ctx.currentTime + offset);
                    gain.gain.linearRampToValueAtTime(0.55, ctx.currentTime + offset + 0.015);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + offset + dur);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + offset);
                    osc.stop(ctx.currentTime + offset + dur + 0.02);
                });
                return true;
            } catch (e) {
                return false;
            }
        }

        /**
         * Putar suara bel WAV secara SINKRON (wajib untuk browser HP Android & iOS).
         */
        function playBeep(isUserGesture = false) {
            const audio = getBellAudio();
            if (audio) {
                try {
                    audio.muted = false;
                    audio.volume = 1.0;
                    audio.currentTime = 0;
                    const playPromise = audio.play();
                    if (playPromise && typeof playPromise.then === 'function') {
                        playPromise.then(() => {
                            bellUnlocked = true;
                            updateAudioStatusUI();
                        }).catch(() => {
                            // Jika browser memblokir <audio>, coba fallback Web Audio
                            if (isUserGesture) {
                                const ok = playWebAudioFallbackSync();
                                if (ok) {
                                    bellUnlocked = true;
                                    updateAudioStatusUI();
                                }
                            } else {
                                bellUnlocked = false;
                                updateAudioStatusUI();
                            }
                        });
                    } else {
                        bellUnlocked = true;
                        updateAudioStatusUI();
                    }
                } catch (e) {
                    playWebAudioFallbackSync();
                }
            } else {
                playWebAudioFallbackSync();
            }

            if (navigator.vibrate) {
                try { navigator.vibrate([220, 100, 220, 100, 300]); } catch (e) {}
            }
        }

        function testNotifSound() {
            // Dipanggil langsung & sinkron dari event onclick tombol speaker / banner
            playBeep(true);
            showAdminToast('Tes suara notifikasi kasir berbunyi!', 'success');
        }

        // Prime <audio> diam-diam pada sentuhan pertama layar agar bunyi otomatis saat pesanan masuk
        function primeAudioOnFirstInteraction() {
            stopTitleBlink();
            if (bellUnlocked) return;
            const audio = getBellAudio();
            if (!audio) return;
            try {
                audio.muted = true;
                const p = audio.play();
                if (p && typeof p.then === 'function') {
                    p.then(() => {
                        audio.pause();
                        audio.currentTime = 0;
                        audio.muted = false;
                        bellUnlocked = true;
                        updateAudioStatusUI();
                    }).catch(() => {
                        audio.muted = false;
                    });
                }
            } catch (e) {
                audio.muted = false;
            }
        }

        function startTitleBlink(count) {
            if (titleBlinkTimer) clearInterval(titleBlinkTimer);
            let toggle = false;
            titleBlinkTimer = setInterval(() => {
                document.title = toggle ? originalDocTitle : `(${count}) PESANAN BARU! | Sensasi Coffe`;
                toggle = !toggle;
            }, 900);
        }

        function stopTitleBlink() {
            if (titleBlinkTimer) {
                clearInterval(titleBlinkTimer);
                titleBlinkTimer = null;
                document.title = originalDocTitle;
            }
        }

        ['click', 'touchstart', 'keydown'].forEach(evt => {
            document.addEventListener(evt, primeAudioOnFirstInteraction, { passive: true });
        });

        updateAudioStatusUI();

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
                        const freshOrders = data.new_orders.filter(o => !seenOrderIds.has(String(o.id)));
                        freshOrders.forEach(order => {
                            seenOrderIds.add(String(order.id));
                            showAdminToast(
                                `Pesanan baru: ${order.customer_name} (Meja ${order.table_number}) - ${order.payment}`,
                                'success',
                                order.url
                            );
                        });
                        if (freshOrders.length > 0) {
                            playBeep(false);
                            startTitleBlink(data.pending_count || freshOrders.length);
                        }
                    }
                    sinceTs = data.server_time;
                })
                .catch(() => {});
        }

        pollNewOrders();
        setInterval(pollNewOrders, 5000);
    </script>

    @if(\App\Services\FcmService::isWebPushConfigured())
    <script src="https://www.gstatic.com/firebasejs/10.14.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.14.1/firebase-messaging-compat.js"></script>
    <script>
        const FCM_CONFIG = {
            apiKey: @json(config('firebase.api_key')),
            authDomain: @json(config('firebase.auth_domain')),
            projectId: @json(config('firebase.project_id')),
            storageBucket: @json(config('firebase.storage_bucket')),
            messagingSenderId: @json(config('firebase.messaging_sender_id')),
            appId: @json(config('firebase.app_id')),
        };
        const FCM_VAPID_KEY = @json(config('firebase.vapid_key'));
        const FCM_STORE_URL = '{{ route('admin.fcm.store') }}';
        let fcmMessaging = null;

        function initFirebaseClient() {
            if (!('Notification' in window) || !('serviceWorker' in navigator)) return;
            try {
                if (!firebase.apps.length) {
                    firebase.initializeApp(FCM_CONFIG);
                }
                fcmMessaging = firebase.messaging();

                fcmMessaging.onMessage((payload) => {
                    const d = payload.data || {};
                    const orderId = d.order_id ? String(d.order_id) : null;
                    if (orderId && seenOrderIds.has(orderId)) return;
                    if (orderId) seenOrderIds.add(orderId);

                    const title = d.title || payload.notification?.title || 'Pesanan Baru';
                    const body = d.body || payload.notification?.body || 'Ada pesanan baru masuk.';
                    const url = d.url || '{{ route('admin.orders.index') }}';
                    showAdminToast(`${title}: ${body}`, 'success', url);
                    playBeep(false);
                    startTitleBlink(1);
                });

                const banner = document.getElementById('fcm-enable-banner');
                if (Notification.permission === 'granted') {
                    if (banner) banner.style.display = 'none';
                    registerFcmToken(false);
                } else if (Notification.permission === 'default') {
                    if (banner) banner.style.display = 'flex';
                }
            } catch (e) {
                console.warn('FCM init skipped:', e);
            }
        }

        async function registerFcmToken(showFeedback = false) {
            if (!fcmMessaging) return;
            try {
                const swReg = await navigator.serviceWorker.register('/firebase-messaging-sw.js', { scope: '/' });
                const token = await fcmMessaging.getToken({
                    vapidKey: FCM_VAPID_KEY,
                    serviceWorkerRegistration: swReg,
                });
                if (token) {
                    await fetch(FCM_STORE_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            token: token,
                            device_label: navigator.userAgent.slice(0, 140),
                        }),
                    });
                    const banner = document.getElementById('fcm-enable-banner');
                    if (banner) banner.style.display = 'none';
                    window.dispatchEvent(new CustomEvent('fcm-token-updated'));
                    if (showFeedback) {
                        showAdminToast('Push Notifikasi HP aktif! Kasir akan tetap dapat notif meski layar mati.', 'success');
                    }
                }
            } catch (err) {
                if (showFeedback) {
                    showAdminToast('Gagal mengaktifkan Push Notifikasi. Pastikan pakai HTTPS & izinkan notifikasi browser.', 'warning');
                }
            }
        }

        async function enablePushNotifications() {
            if (!('Notification' in window)) {
                showAdminToast('Browser HP ini belum mendukung Web Push Notification.', 'warning');
                return;
            }
            playBeep(true);
            const perm = await Notification.requestPermission();
            if (perm === 'granted') {
                await registerFcmToken(true);
            } else {
                showAdminToast('Izin notifikasi ditolak. Aktifkan izin notifikasi di pengaturan browser HP.', 'error');
            }
        }

        initFirebaseClient();
    </script>
    @endif
    @endif
    @stack('scripts')
</body>
</html>
