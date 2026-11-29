<style>
    .qr-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 4, 3, 0.88);
        backdrop-filter: blur(6px);
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .qr-modal-backdrop.open { display: flex; }
    .qr-modal-card {
        width: 100%;
        max-width: 420px;
        background: #B01D06;
        border: 1.5px solid #F5705A;
        border-radius: 18px;
        padding: 1rem;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
        color: #FFFFFF;
    }
    .qr-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }
    .qr-modal-title {
        font-size: 0.96rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .qr-close-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid rgba(255, 227, 221, 0.4);
        background: #8F1805;
        color: #FFFFFF;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .qr-close-btn:hover { background: #5C0D0C; }

    #qr-reader-box {
        width: 100%;
        min-height: 260px;
        border-radius: 12px;
        overflow: hidden;
        background: #140403;
        border: 2px solid rgba(255, 227, 221, 0.45);
        position: relative;
    }
    #qr-reader-box video {
        width: 100% !important;
        border-radius: 10px;
    }
    .qr-status-bar {
        margin-top: 0.7rem;
        padding: 8px 10px;
        border-radius: 10px;
        background: #8F1805;
        border: 1px solid rgba(255, 227, 221, 0.25);
        font-size: 0.78rem;
        font-weight: 600;
        text-align: center;
        color: #FFE3DD;
    }
    .qr-status-bar.status-success {
        background: #15803D;
        border-color: #166534;
        color: #FFFFFF;
    }
    .qr-status-bar.status-error {
        background: #991B1B;
        border-color: #7F1D1D;
        color: #FFFFFF;
    }
    .qr-manual-form {
        display: flex;
        gap: 6px;
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
    }
</style>

<div id="qr-scanner-modal" class="qr-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="qr-modal-heading">
    <div class="qr-modal-card">
        <div class="qr-modal-header">
            <div class="qr-modal-title" id="qr-modal-heading">
                <i class="fas fa-qrcode" style="color:#FFE3DD"></i>
                <span>Scan QR Pesanan Customer</span>
            </div>
            <button type="button" class="qr-close-btn" onclick="closeQrScanner()" title="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="qr-reader-box"></div>

        <div id="qr-status-bar" class="qr-status-bar">
            <i class="fas fa-camera"></i> Menyiapkan kamera...
        </div>

        <form class="qr-manual-form" onsubmit="submitManualQrCode(event)">
            <input type="text" id="qr-manual-input" class="form-control" style="font-size:0.8rem"
                   placeholder="Atau ketik kode: ORD-..." autocomplete="off">
            <button type="submit" class="btn btn-primary btn-sm" style="white-space:nowrap">
                <i class="fas fa-arrow-right"></i> Buka
            </button>
        </form>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
<script>
    const QR_LOOKUP_URL = '{{ route('admin.orders.lookup') }}';
    let qrScannerInstance = null;
    let qrScannerRunning = false;
    let qrLookupBusy = false;

    function setQrStatus(msg, state = '') {
        const bar = document.getElementById('qr-status-bar');
        if (!bar) return;
        bar.className = 'qr-status-bar' + (state ? ' status-' + state : '');
        bar.innerHTML = msg;
    }

    function openQrScanner() {
        const modal = document.getElementById('qr-scanner-modal');
        if (!modal) return;
        modal.classList.add('open');
        qrLookupBusy = false;
        setQrStatus('<i class="fas fa-camera"></i> Mengaktifkan kamera belakang...');
        startQrCamera();
    }

    function stopQrCamera() {
        if (qrScannerInstance && qrScannerRunning) {
            qrScannerRunning = false;
            return qrScannerInstance.stop().then(() => {
                try { qrScannerInstance.clear(); } catch (e) {}
            }).catch(() => {});
        }
        return Promise.resolve();
    }

    function closeQrScanner() {
        stopQrCamera();
        const modal = document.getElementById('qr-scanner-modal');
        if (modal) modal.classList.remove('open');
        qrLookupBusy = false;
    }

    function startQrCamera() {
        if (typeof Html5Qrcode === 'undefined') {
            setQrStatus('<i class="fas fa-exclamation-triangle"></i> Pustaka scanner belum termuat. Ketik kode pesanan di bawah.', 'error');
            return;
        }

        if (!qrScannerInstance) {
            qrScannerInstance = new Html5Qrcode('qr-reader-box');
        }

        stopQrCamera().then(() => {
            qrScannerInstance.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    if (qrLookupBusy) return;
                    qrLookupBusy = true;
                    handleQrLookup(decodedText, true);
                },
                () => {}
            ).then(() => {
                qrScannerRunning = true;
                setQrStatus('<i class="fas fa-qrcode"></i> Arahkan kamera ke QR pesanan customer');
            }).catch((err) => {
                qrScannerRunning = false;
                const hint = location.protocol !== 'https:' && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1'
                    ? 'Akses kamera di HP membutuhkan HTTPS. Gunakan input kode di bawah.'
                    : 'Izin kamera ditolak atau kamera tidak tersedia. Gunakan input kode di bawah.';
                setQrStatus('<i class="fas fa-video-slash"></i> ' + hint, 'error');
            });
        });
    }

    function submitManualQrCode(e) {
        e.preventDefault();
        const input = document.getElementById('qr-manual-input');
        const code = (input ? input.value : '').trim();
        if (!code) {
            setQrStatus('<i class="fas fa-exclamation-circle"></i> Masukkan kode pesanan terlebih dahulu.', 'error');
            return;
        }
        handleQrLookup(code, false);
    }

    function handleQrLookup(rawCode, fromCamera) {
        setQrStatus('<i class="fas fa-spinner fa-spin"></i> Mencari pesanan ' + rawCode + '...');
        if (fromCamera) {
            stopQrCamera();
        }

        fetch(`${QR_LOOKUP_URL}?code=${encodeURIComponent(rawCode)}`, {
            headers: { 'Accept': 'application/json' },
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.found && data.redirect_url) {
                setQrStatus('<i class="fas fa-check-circle"></i> Pesanan ' + data.order_code + ' ditemukan! Membuka detail...', 'success');
                if (typeof playBeep === 'function') {
                    try { playBeep(); } catch (e) {}
                }
                if (typeof showAdminToast === 'function') {
                    showAdminToast('QR terbaca: ' + data.order_code + ' — membuka detail pesanan', 'success');
                }
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                }, 250);
            } else {
                const msg = (data && data.message) ? data.message : 'Pesanan tidak ditemukan.';
                setQrStatus('<i class="fas fa-exclamation-circle"></i> ' + msg, 'error');
                if (typeof showAdminToast === 'function') {
                    showAdminToast(msg, 'error');
                }
                qrLookupBusy = false;
                if (fromCamera) {
                    setTimeout(() => {
                        const modal = document.getElementById('qr-scanner-modal');
                        if (modal && modal.classList.contains('open')) {
                            startQrCamera();
                        }
                    }, 1800);
                }
            }
        })
        .catch(() => {
            setQrStatus('<i class="fas fa-exclamation-circle"></i> Gagal memeriksa kode pesanan. Coba lagi.', 'error');
            qrLookupBusy = false;
            if (fromCamera) {
                setTimeout(() => startQrCamera(), 1500);
            }
        });
    }

    document.getElementById('qr-scanner-modal')?.addEventListener('click', function(e) {
        if (e.target === this) closeQrScanner();
    });
</script>
