<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#E62609">
    <title>Daftar Akun Kasir | Sensasi Coffe</title>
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
        .reg-container { width: 100%; max-width: 420px; padding: 1.5rem; }
        .reg-brand { text-align: center; margin-bottom: 1.25rem; }
        .reg-brand h1 { font-size: 1.55rem; font-weight: 800; margin-top: 0.35rem; }
        .reg-brand p { color: #FFD2C8; font-size: 0.8rem; margin-top: 3px; }

        .reg-card {
            background: #B01D06;
            border: 1px solid #F5705A;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 12px 32px rgba(0,0,0,0.35);
        }
        .reg-title { font-size: 1rem; font-weight: 700; margin-bottom: 0.4rem; }
        .reg-note {
            font-size: 0.76rem;
            color: #FFD2C8;
            line-height: 1.45;
            margin-bottom: 1.1rem;
            background: rgba(0,0,0,0.2);
            padding: 8px 10px;
            border-radius: 8px;
        }

        .form-group { margin-bottom: 0.95rem; }
        .form-label { display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 5px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #FFD2C8; font-size: 0.82rem; }
        .form-control {
            width: 100%;
            background: #8F1805;
            border: 1.5px solid #F5705A;
            border-radius: 10px;
            padding: 10px 14px 10px 38px;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 0.88rem;
        }
        .form-control:focus { outline: none; border-color: #FFE3DD; }
        .form-control::placeholder { color: rgba(255,210,200,0.65); }

        .field-error { color: #FFE08A; font-size: 0.74rem; margin-top: 4px; }

        /* Pilihan Peran & Divisi */
        .choice-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .choice-grid input { position: absolute; opacity: 0; pointer-events: none; }
        .choice-opt { position: relative; }
        .choice-card {
            display: flex; align-items: center; justify-content: center; gap: 7px;
            padding: 10px 8px; border-radius: 10px; cursor: pointer;
            background: #8F1805; border: 1.5px solid rgba(255,227,221,0.35);
            color: #FFFFFF; font-weight: 700; font-size: 0.84rem;
            transition: all 0.18s ease;
        }
        .choice-card:hover { border-color: #FFFFFF; background: #751304; }
        .choice-opt input:checked + .choice-card {
            background: #FFFFFF; color: #5C0D0C; border: 2px solid #16A34A;
            box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        }
        .choice-hint { font-size: 0.7rem; color: #FFD2C8; margin-top: 5px; line-height: 1.35; }

        .submit-btn {
            width: 100%;
            background: #5C0D0C;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-family: inherit;
            font-weight: 800;
            font-size: 0.92rem;
            cursor: pointer;
            margin-top: 0.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .submit-btn:hover { background: #3D0807; }

        .login-cta {
            margin-top: 1rem;
            padding-top: 0.9rem;
            border-top: 1px solid rgba(255,255,255,0.12);
            text-align: center;
            font-size: 0.8rem;
            color: #FFD2C8;
        }
        .login-cta a { color: #FFFFFF; font-weight: 800; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="reg-container">
        <div class="reg-brand">
            <img src="/images/logo.png" alt="Sensasi Coffe" style="height:44px;object-fit:contain;margin-bottom:4px"
                 onerror="this.style.display='none'">
            <h1>Sensasi Coffe</h1>
            <p>Pendaftaran Akun Kasir / Admin Divisi</p>
        </div>

        <div class="reg-card">
            <div class="reg-title"><i class="fas fa-user-plus"></i> Ajukan Akun Baru</div>
            <div class="reg-note">
                <i class="fas fa-info-circle"></i>
                Pilih peran &amp; divisi yang diminta. Anda menentukan password sendiri. Akun aktif setelah disetujui oleh <strong>Super Admin</strong> (atau <strong>Admin</strong> divisi yang sama untuk akun Kasir).
            </div>

            <form action="{{ route('admin.register.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Daftar Sebagai</label>
                    <div class="choice-grid">
                        <label class="choice-opt">
                            <input type="radio" name="role" value="kasir" {{ old('role', 'kasir') === 'kasir' ? 'checked' : '' }}>
                            <span class="choice-card"><i class="fas fa-cash-register"></i> Kasir</span>
                        </label>
                        <label class="choice-opt">
                            <input type="radio" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}>
                            <span class="choice-card"><i class="fas fa-user-shield"></i> Admin</span>
                        </label>
                    </div>
                    @error('role') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Divisi yang Diminta</label>
                    <div class="choice-grid">
                        <label class="choice-opt">
                            <input type="radio" name="division" value="food" {{ old('division') === 'food' ? 'checked' : '' }} required>
                            <span class="choice-card"><i class="fas fa-utensils"></i> Makanan</span>
                        </label>
                        <label class="choice-opt">
                            <input type="radio" name="division" value="drink" {{ old('division') === 'drink' ? 'checked' : '' }}>
                            <span class="choice-card"><i class="fas fa-mug-hot"></i> Minuman</span>
                        </label>
                    </div>
                    <div class="choice-hint">Akun hanya bisa mengelola &amp; memproses pesanan sesuai divisi yang disetujui.</div>
                    @error('division') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="name" class="form-control"
                               placeholder="Nama lengkap" value="{{ old('name') }}" required autofocus>
                    </div>
                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" class="form-control"
                               placeholder="kasir@domain.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password (minimal 8 karakter)</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control"
                               placeholder="Tentukan password Anda" required minlength="8">
                    </div>
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Ulangi password" required minlength="8">
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Kirim Permintaan Akun
                </button>
            </form>

            <div class="login-cta">
                Sudah punya akun? <a href="{{ route('admin.login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>
</body>
</html>
