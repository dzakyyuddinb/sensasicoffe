@extends('layouts.admin')

@section('title', 'Akun Saya')
@section('page-title', 'Akun Saya')
@section('page-subtitle', 'Informasi akun & ganti password')

@section('content')
<div class="card">
    <div style="font-size:0.75rem;font-weight:700;color:var(--text-muted);margin-bottom:8px">INFORMASI AKUN</div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
        <div style="font-weight:800;font-size:0.98rem">{{ $user->name }}</div>
        <span class="admin-role-pill">{{ strtoupper($user->role) }}</span>
    </div>
    <div style="font-size:0.8rem;color:var(--text-muted)">{{ $user->email }}</div>
</div>

@if($user->isKasir())
<div class="card">
    <div style="font-size:0.9rem;font-weight:800;margin-bottom:0.65rem;display:flex;align-items:center;justify-content:space-between">
        <span><i class="fas fa-bell" style="color:var(--primary-light)"></i> Notifikasi Push HP (FCM)</span>
        <span class="badge {{ ($fcmWebConfigured && $fcmServerConfigured) ? 'badge-green' : 'badge-yellow' }}">
            {{ ($fcmWebConfigured && $fcmServerConfigured) ? 'Server Siap' : 'Belum Lengkap' }}
        </span>
    </div>

    <div style="display:flex;flex-direction:column;gap:6px;font-size:0.8rem;margin-bottom:0.85rem;background:var(--card2);padding:10px;border-radius:10px;border:1px solid rgba(255,227,221,0.2)">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <span style="color:var(--text-muted)">Izin Browser Perangkat Ini</span>
            <span id="fcm-perm-badge" class="badge badge-gray">Memeriksa...</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center">
            <span style="color:var(--text-muted)">Perangkat Terdaftar</span>
            <strong id="fcm-token-count">{{ $fcmTokenCount }} perangkat</strong>
        </div>
    </div>

    @if($fcmWebConfigured && $fcmServerConfigured)
        <div style="display:flex;flex-direction:column;gap:8px">
            <button type="button" class="btn btn-outline" style="width:100%" onclick="enablePushNotifications()">
                <i class="fas fa-mobile-screen-button"></i> Aktifkan / Sinkronkan Perangkat Ini
            </button>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <button type="button" class="btn btn-success btn-sm" id="btn-test-fcm-now" onclick="triggerFcmTest(0)" style="padding:9px 8px">
                    <i class="fas fa-paper-plane"></i> Tes Push Sekarang
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="btn-test-fcm-delay" onclick="triggerFcmTest(5)" style="padding:9px 8px">
                    <i class="fas fa-clock"></i> Tes Tunda 5 Detik
                </button>
            </div>
        </div>
        <div id="fcm-test-hint" class="form-hint" style="margin-top:8px;line-height:1.45">
            <i class="fas fa-info-circle"></i>
            Untuk menguji notifikasi saat layar HP mati / keluar browser: ketuk <strong>Tes Tunda 5 Detik</strong> lalu segera minimize browser atau kunci layar HP.
        </div>
    @else
        <div class="form-hint" style="line-height:1.45">
            <i class="fas fa-exclamation-triangle"></i>
            Konfigurasi Firebase Web/Server belum lengkap di environment server.
        </div>
    @endif
</div>
@endif

<form action="{{ route('admin.account.password') }}" method="POST" class="card">
    @csrf @method('PUT')

    <div style="font-size:0.9rem;font-weight:800;margin-bottom:0.85rem">
        <i class="fas fa-key" style="color:var(--primary-light)"></i> Ganti Password
    </div>

    <div class="form-group">
        <label class="form-label">Password Saat Ini</label>
        <input type="password" name="current_password" class="form-control" required>
        @error('current_password') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label class="form-label">Password Baru (minimal 8 karakter)</label>
        <input type="password" name="password" class="form-control" required minlength="8">
        @error('password') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label class="form-label">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" class="form-control" required minlength="8">
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%">
        <i class="fas fa-save"></i> Simpan Password Baru
    </button>
</form>
@endsection

@if($user->isKasir())
@push('scripts')
<script>
    function refreshFcmPermissionUI() {
        const badge = document.getElementById('fcm-perm-badge');
        if (!badge) return;
        if (!('Notification' in window) || !('serviceWorker' in navigator)) {
            badge.className = 'badge badge-red';
            badge.textContent = 'Tidak Didukung';
            return;
        }
        const p = Notification.permission;
        if (p === 'granted') {
            badge.className = 'badge badge-green';
            badge.textContent = 'Diizinkan';
        } else if (p === 'denied') {
            badge.className = 'badge badge-red';
            badge.textContent = 'Diblokir Browser';
        } else {
            badge.className = 'badge badge-yellow';
            badge.textContent = 'Belum Diaktifkan';
        }
    }

    async function triggerFcmTest(delaySeconds) {
        const hint = document.getElementById('fcm-test-hint');
        const btnNow = document.getElementById('btn-test-fcm-now');
        const btnDelay = document.getElementById('btn-test-fcm-delay');

        const sendNow = async () => {
            if (btnNow) btnNow.disabled = true;
            if (btnDelay) btnDelay.disabled = true;
            try {
                const resp = await fetch('{{ route('admin.fcm.test') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                });
                const data = await resp.json();
                showAdminToast(data.message || (data.ok ? 'Tes push terkirim!' : 'Gagal mengirim tes push.'), data.ok ? 'success' : 'error');
            } catch (e) {
                showAdminToast('Gagal menghubungi server untuk tes push.', 'error');
            } finally {
                if (btnNow) btnNow.disabled = false;
                if (btnDelay) btnDelay.disabled = false;
            }
        };

        if (delaySeconds > 0) {
            if (btnNow) btnNow.disabled = true;
            if (btnDelay) btnDelay.disabled = true;
            let left = delaySeconds;
            showAdminToast(`Tes push akan dikirim dalam ${left} detik — silakan kunci layar/minimize HP sekarang!`, 'warning');
            if (hint) hint.innerHTML = `<i class="fas fa-hourglass-half"></i> Mengirim tes push dalam <strong>${left} detik</strong>... Silakan minimize browser atau kunci layar HP.`;
            const timer = setInterval(() => {
                left--;
                if (left > 0) {
                    if (hint) hint.innerHTML = `<i class="fas fa-hourglass-half"></i> Mengirim tes push dalam <strong>${left} detik</strong>...`;
                } else {
                    clearInterval(timer);
                    if (hint) hint.innerHTML = '<i class="fas fa-paper-plane"></i> Mengirim push FCM...';
                    sendNow();
                }
            }, 1000);
        } else {
            sendNow();
        }
    }

    window.addEventListener('fcm-token-updated', () => {
        refreshFcmPermissionUI();
        const cntEl = document.getElementById('fcm-token-count');
        if (cntEl && cntEl.textContent.startsWith('0')) {
            cntEl.textContent = '1 perangkat';
        }
    });

    refreshFcmPermissionUI();
</script>
@endpush
@endif
