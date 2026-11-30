<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#E62609">
    <title>Login Kasir &amp; Admin | Sensasi Coffe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #E62609 0%, #C21F07 100%);
            color: #FFFFFF;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container { width: 100%; max-width: 420px; padding: 1.5rem; }
        .login-brand { text-align: center; margin-bottom: 1.5rem; }
        .login-brand .logo { font-size: 2.8rem; }
        .login-brand h1 { font-size: 1.7rem; font-weight: 800; margin-top: 0.4rem; }
        .login-brand h1 span { color: #FFE3DD; }
        .login-brand p { color: #FFD2C8; font-size: 0.85rem; margin-top: 4px; }

        .login-card {
            background: #B01D06;
            border: 1px solid #F5705A;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 12px 32px rgba(0,0,0,0.35);
        }

        /* Role Switcher Tabs (Kasir kiri, Admin kanan) */
        .role-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            background: #8F1805;
            border: 1px solid rgba(245, 112, 90, 0.5);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 1.25rem;
        }
        .role-tab {
            border: none;
            border-radius: 9px;
            padding: 10px 8px;
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 700;
            color: #FFD2C8;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .role-tab.active {
            background: #5C0D0C;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(0,0,0,0.28);
        }

        .login-title { font-size: 1rem; font-weight: 700; margin-bottom: 1.1rem; display: flex; align-items: center; gap: 7px; }

        .form-group { margin-bottom: 1.05rem; }
        .form-label { display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap > i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #FFD2C8; font-size: 0.85rem; pointer-events: none; }
        .form-control {
            width: 100%;
            background: #8F1805;
            border: 1.5px solid #F5705A;
            border-radius: 10px;
            padding: 11px 44px 11px 40px;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 0.9rem;
        }
        .form-control:focus { outline: none; border-color: #FFE3DD; }
        .form-control::placeholder { color: rgba(255,210,200,0.65); }

        .toggle-pw {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFD2C8;
            cursor: pointer;
            background: transparent;
            border: none;
            border-radius: 8px;
            padding: 0;
        }
        .toggle-pw:hover { color: #FFFFFF; background: rgba(255,255,255,0.1); }
        .toggle-pw i { position: static; transform: none; font-size: 0.9rem; }

        .remember-row { display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 1.1rem; }
        .remember-row input { accent-color: #5C0D0C; width: 16px; height: 16px; }
        .remember-row span { font-size: 0.82rem; color: #FFD2C8; }

        .login-btn {
            width: 100%;
            background: #5C0D0C;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-family: inherit;
            font-weight: 800;
            font-size: 0.95rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s;
        }
        .login-btn:hover { background: #3D0807; }

        .register-cta {
            margin-top: 1.05rem;
            padding-top: 0.95rem;
            border-top: 1px solid rgba(255,255,255,0.12);
            text-align: center;
            font-size: 0.82rem;
            color: #FFD2C8;
        }
        .register-cta a { color: #FFFFFF; font-weight: 800; text-decoration: underline; }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 0.85rem;
            color: #FFD2C8;
            font-size: 0.8rem;
            text-decoration: none;
        }

        .alert-error {
            background: #991B1B;
            border: 1.5px solid #7F1D1D;
            color: #FFFFFF;
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 0.83rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.35);
        }
        .alert-success {
            background: #15803D;
            border: 1.5px solid #166534;
            color: #FFFFFF;
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 0.83rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.35);
        }
    </style>
</head>
<body>
    @php($initialRole = old('login_as', request('role') === 'admin' ? 'admin' : 'kasir'))
    <div class="login-container">
        <div class="login-brand">
            <img src="/images/logo.png" alt="Sensasi Coffe" style="height:48px;object-fit:contain;margin-bottom:6px"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
            <div class="logo" style="display:none"><i class="fas fa-mug-hot"></i></div>
            <h1>Sensasi <span>Coffe</span></h1>
            <p>Panel Kasir &amp; Admin</p>
        </div>

        <div class="login-card">
            <!-- Pilihan Role: Kasir (kiri) | Admin (kanan) -->
            <div class="role-tabs" role="tablist">
                <button type="button" id="tab-kasir" class="role-tab {{ $initialRole === 'kasir' ? 'active' : '' }}" onclick="selectRole('kasir')">
                    <i class="fas fa-cash-register"></i> Kasir
                </button>
                <button type="button" id="tab-admin" class="role-tab {{ $initialRole === 'admin' ? 'active' : '' }}" onclick="selectRole('admin')">
                    <i class="fas fa-user-shield"></i> Admin
                </button>
            </div>

            <div class="login-title">
                <i class="fas fa-lock"></i>
                <span id="login-title-text">{{ $initialRole === 'admin' ? 'Masuk sebagai Admin' : 'Masuk sebagai Kasir' }}</span>
            </div>

            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <input type="hidden" name="login_as" id="login-as-input" value="{{ $initialRole }}">

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" id="email-input" class="form-control"
                               placeholder="{{ $initialRole === 'admin' ? 'admin@domain.com' : 'kasir@domain.com' }}"
                               value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control"
                               placeholder="Masukkan password" id="password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw()">
                            <i class="fas fa-eye" id="pw-icon"></i>
                        </button>
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.1rem">
                    <label class="remember-row" style="margin-bottom:0">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" style="font-size:0.8rem;color:#FFE3DD;font-weight:700;text-decoration:underline">
                        Lupa password?
                    </a>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span id="login-btn-text">{{ $initialRole === 'admin' ? 'Masuk sebagai Admin' : 'Masuk sebagai Kasir' }}</span>
                </button>
            </form>

            <div class="register-cta" id="register-cta" style="{{ $initialRole === 'admin' ? 'display:none' : '' }}">
                Belum punya akun kasir?
                <a href="{{ route('admin.register') }}">Daftar sebagai Kasir</a>
            </div>

            <a href="{{ route('customer.dashboard') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke halaman menu
            </a>
        </div>
    </div>

    <script>
        function selectRole(role) {
            const isAdmin = role === 'admin';
            document.getElementById('login-as-input').value = role;
            document.getElementById('tab-kasir').classList.toggle('active', !isAdmin);
            document.getElementById('tab-admin').classList.toggle('active', isAdmin);
            document.getElementById('login-title-text').textContent = isAdmin ? 'Masuk sebagai Admin' : 'Masuk sebagai Kasir';
            document.getElementById('login-btn-text').textContent = isAdmin ? 'Masuk sebagai Admin' : 'Masuk sebagai Kasir';
            document.getElementById('email-input').placeholder = isAdmin ? 'admin@domain.com' : 'kasir@domain.com';
            document.getElementById('register-cta').style.display = isAdmin ? 'none' : '';
        }

        function togglePw() {
            const input = document.getElementById('password');
            const icon = document.getElementById('pw-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
    </script>
</body>
</html>
