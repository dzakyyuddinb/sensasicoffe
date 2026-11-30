<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#E62609">
    <title>Atur Ulang Password | Sensasi Coffe</title>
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
        .box { width: 100%; max-width: 420px; padding: 1.5rem; }
        .brand { text-align: center; margin-bottom: 1.25rem; }
        .brand h1 { font-size: 1.55rem; font-weight: 800; margin-top: 0.3rem; }
        .brand p { color: #FFD2C8; font-size: 0.82rem; margin-top: 3px; }
        .card {
            background: #B01D06;
            border: 1px solid #F5705A;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 12px 32px rgba(0,0,0,0.35);
        }
        .card-title { font-size: 1rem; font-weight: 800; margin-bottom: 1rem; display: flex; align-items: center; gap: 7px; }
        .form-group { margin-bottom: 1rem; }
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
        }
        .toggle-pw:hover { color: #FFFFFF; background: rgba(255,255,255,0.1); }
        .submit-btn {
            width: 100%;
            background: #5C0D0C;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-family: inherit;
            font-weight: 800;
            font-size: 0.93rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .submit-btn:hover { background: #3D0807; }
        .alert-error {
            background: #991B1B;
            border: 1.5px solid #7F1D1D;
            color: #FFFFFF;
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="brand">
            <img src="/images/logo.png" alt="Sensasi Coffe" style="height:44px;object-fit:contain;margin-bottom:4px" onerror="this.style.display='none'">
            <h1>Sensasi Coffe</h1>
            <p>Buat Password Baru</p>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-lock-open"></i> Atur Ulang Password</div>

            @if($errors->any())
                <div class="alert-error"><i class="fas fa-exclamation-circle"></i><span>{{ $errors->first() }}</span></div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password Baru (min. 8 karakter)</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="new-pw" class="form-control" placeholder="Password baru" required minlength="8" autofocus>
                        <button type="button" class="toggle-pw" onclick="toggleField('new-pw','ic-1')">
                            <i class="fas fa-eye" id="ic-1"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password_confirmation" id="confirm-pw" class="form-control" placeholder="Ulangi password baru" required minlength="8">
                        <button type="button" class="toggle-pw" onclick="toggleField('confirm-pw','ic-2')">
                            <i class="fas fa-eye" id="ic-2"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-check-circle"></i> Simpan Password Baru
                </button>
            </form>
        </div>
    </div>
    <script>
        function toggleField(id, iconId) {
            const inp = document.getElementById(id);
            const ic = document.getElementById(iconId);
            if (!inp || !ic) return;
            inp.type = inp.type === 'password' ? 'text' : 'password';
            ic.className = inp.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        }
    </script>
</body>
</html>
