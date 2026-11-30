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
        padding: 0.85rem;
        overflow-y: auto;
    }
    .qr-modal-backdrop.open { display: flex; }
    .qr-modal-card {
        width: 100%;
        max-width: 420px;
        max-height: 92dvh;
        overflow-y: auto;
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
        margin-bottom: 0.7rem;
    }
    .qr-modal-title {
        font-size: 0.95rem;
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
        min-height: 240px;
        border-radius: 12px;
        overflow: hidden;
        background: #140403;
        border: 2px solid rgba(255, 227, 221, 0.45);
        position: relative;
    }
    #qr-reader-box video {
        width: 100% !important;
        height: auto !important;
        object-fit: cover;
        border-radius: 10px;
    }

    .qr-cam-tools {
        display: flex;
        gap: 6px;
        margin-top: 0.55rem;
    }
    .qr-cam-tool-btn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 8px;
        border-radius: 8px;
        background: #8F1805;
        border: 1px solid rgba(255, 227, 221, 0.35);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
    }
    .qr-cam-tool-btn:hover { background: #5C0D0C; }

    .qr-status-bar {
        margin-top: 0.55rem;
        padding: 8px 10px;
        border-radius: 10px;
        background: #8F1805;
        border: 1px solid rgba(255, 227, 221, 0.25);
        font-size: 0.76rem;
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

    .qr-manual-wrap {
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid rgba(255, 255, 255, 0.16);
    }
    .qr-manual-form {
        display: flex;
        gap: 6px;
    }
    .qr-manual-hint {
        font-size: 0.7rem;
        color: #FFD2C8;
        margin-top: 4px;
    }

    .qr-suggest-list {
        margin-top: 0.6rem;
        display: flex;
        flex-direction: column;
        gap: 6px;
        max-height: 190px;
        overflow-y: auto;
    }
    .qr-suggest-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 10px;
        border-radius: 10px;
        background: #FFFFFF;
        color: #5C0D0C;
        text-decoration: none;
        border: 1.5px solid #FFE3DD;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.25);
    }
    .qr-suggest-item:hover { background: #FFE3DD; }
    .qr-suggest-code { font-weight: 800; font-size: 0.8rem; color: #E62609; }
    .qr-suggest-meta { font-size: 0.72rem; color: #5C0D0C; font-weight: 600; }
    .qr-suggest-empty {
        text-align: center;
        font-size: 0.75rem;
        color: #FFD2C8;
        padding: 8px;
        background: rgba(0,0,0,0.2);
        border-radius: 8px;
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

        <div class="qr-cam-tools">
            <button type="button" class="qr-cam-tool-btn" id="qr-switch-cam-btn" onclick="switchQrCamera()" style="display:none">
                <i class="fas fa-camera-rotate"></i> Ganti Lensa
            </button>
            <label class="qr-cam-tool-btn" style="margin:0">
                <i class="fas fa-image"></i> Foto / Galeri QR
                <input type="file" id="qr-file-input" accept="image/*" capture="environment" style="display:none" onchange="scanQrFromFile(this)">
            </label>
        </div>

        <div id="qr-status-bar" class="qr-status-bar">
            <i class="fas fa-camera"></i> Menyiapkan kamera...
        </div>

        <div class="qr-manual-wrap">
            <form class="qr-manual-form" onsubmit="submitManualQrCode(event)">
                <input type="text" id="qr-manual-input" class="form-control" style="font-size:0.8rem"
                       placeholder="Ketik 3 karakter terakhir (mis. 001)..." autocomplete="off"
                       oninput="onManualCodeInput(this.value)">
                <button type="submit" class="btn btn-primary btn-sm" style="white-space:nowrap">
                    <i class="fas fa-arrow-right"></i> Buka
                </button>
            </form>
            <div class="qr-manual-hint">
                <i class="fas fa-lightbulb"></i> Ketik minimal 3 angka/huruf terakhir no. pesanan untuk melihat pesanan menunggu konfirmasi.
            </div>
            <div id="qr-suggest-list" class="qr-suggest-list" style="display:none"></div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const QR_LOOKUP_URL = '{{ route('admin.orders.lookup') }}';
    let qrScannerInstance = null;
    let qrScannerRunning = false;
    let qrLookupBusy = false;
    let qrCamerasList = [];
    let qrCameraIndex = 0;
    let qrSuggestTimer = null;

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
        const input = document.getElementById('qr-manual-input');
        const list = document.getElementById('qr-suggest-list');
        if (input) input.value = '';
        if (list) { list.innerHTML = ''; list.style.display = 'none'; }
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

    function pickPreferredCameraIndex(cameras) {
        if (!cameras || cameras.length === 0) return 0;
        // Prioritaskan kamera belakang utama (hindari ultra-wide / macro jika ada label)
        const backCams = cameras
            .map((c, idx) => ({ c, idx, label: (c.label || '').toLowerCase() }))
            .filter(x => x.label.includes('back') || x.label.includes('rear') || x.label.includes('environment'));
        if (backCams.length > 0) {
            const mainBack = backCams.find(x => !x.label.includes('ultra') && !x.label.includes('wide') && !x.label.includes('0.5') && !x.label.includes('macro'));
            return (mainBack || backCams[0]).idx;
        }
        return cameras.length - 1;
    }

    function createScannerInstance() {
        if (qrScannerInstance) return qrScannerInstance;
        const opts = { verbose: false };
        if (typeof Html5QrcodeSupportedFormats !== 'undefined') {
            opts.formatsToSupport = [Html5QrcodeSupportedFormats.QR_CODE];
        }
        opts.experimentalFeatures = { useBarCodeDetectorIfSupported: true };
        qrScannerInstance = new Html5Qrcode('qr-reader-box', opts);
        return qrScannerInstance;
    }

    function startWithTarget(cameraIdOrConfig) {
        const scanner = createScannerInstance();
        const scanConfig = {
            fps: 12,
            qrbox: function(viewfinderWidth, viewfinderHeight) {
                const size = Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.72);
                const clamped = Math.max(170, Math.min(260, size));
                return { width: clamped, height: clamped };
            },
            aspectRatio: 1.0,
        };

        return scanner.start(
            cameraIdOrConfig,
            scanConfig,
            (decodedText) => {
                if (qrLookupBusy) return;
                qrLookupBusy = true;
                handleQrLookup(decodedText, true);
            },
            () => {}
        ).then(() => {
            qrScannerRunning = true;
            setQrStatus('<i class="fas fa-qrcode"></i> Arahkan kamera ke QR pesanan customer');
        });
    }

    function startQrCamera() {
        if (typeof Html5Qrcode === 'undefined') {
            setQrStatus('<i class="fas fa-exclamation-triangle"></i> Pustaka scanner belum termuat. Gunakan Foto QR atau ketik 3 digit terakhir di bawah.', 'error');
            return;
        }

        createScannerInstance();

        stopQrCamera().then(() => {
            Html5Qrcode.getCameras().then(cameras => {
                qrCamerasList = cameras || [];
                const switchBtn = document.getElementById('qr-switch-cam-btn');
                if (switchBtn) switchBtn.style.display = qrCamerasList.length > 1 ? 'inline-flex' : 'none';

                if (qrCamerasList.length > 0) {
                    qrCameraIndex = pickPreferredCameraIndex(qrCamerasList);
                    return startWithTarget(qrCamerasList[qrCameraIndex].id);
                }
                return startWithTarget({ facingMode: 'environment' });
            }).catch(() => {
                return startWithTarget({ facingMode: 'environment' });
            }).catch(() => {
                qrScannerRunning = false;
                const hint = location.protocol !== 'https:' && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1'
                    ? 'Kamera live butuh HTTPS. Gunakan tombol Foto QR atau ketik 3 digit terakhir.'
                    : 'Kamera live gagal dibuka. Coba tombol Foto / Galeri QR atau ketik 3 digit terakhir.';
                setQrStatus('<i class="fas fa-video-slash"></i> ' + hint, 'error');
            });
        });
    }

    function switchQrCamera() {
        if (!qrCamerasList || qrCamerasList.length < 2) return;
        qrCameraIndex = (qrCameraIndex + 1) % qrCamerasList.length;
        setQrStatus('<i class="fas fa-camera-rotate"></i> Mengganti kamera...');
        stopQrCamera().then(() => startWithTarget(qrCamerasList[qrCameraIndex].id))
            .catch(() => setQrStatus('<i class="fas fa-exclamation-triangle"></i> Gagal mengganti kamera.', 'error'));
    }

    function scanQrFromFile(inputEl) {
        if (!inputEl.files || !inputEl.files[0]) return;
        const file = inputEl.files[0];
        inputEl.value = '';
        if (typeof Html5Qrcode === 'undefined') {
            setQrStatus('<i class="fas fa-exclamation-triangle"></i> Scanner belum siap.', 'error');
            return;
        }
        setQrStatus('<i class="fas fa-spinner fa-spin"></i> Membaca QR dari foto...');
        stopQrCamera().then(() => {
            const scanner = createScannerInstance();
            return scanner.scanFile(file, false);
        }).then(decodedText => {
            handleQrLookup(decodedText, false);
        }).catch(() => {
            setQrStatus('<i class="fas fa-exclamation-circle"></i> QR tidak terbaca dari foto. Pastikan QR jelas & tidak silau.', 'error');
        });
    }

    function onManualCodeInput(val) {
        const trimmed = (val || '').trim();
        const list = document.getElementById('qr-suggest-list');
        if (!list) return;

        if (qrSuggestTimer) clearTimeout(qrSuggestTimer);

        if (trimmed.length < 3) {
            list.innerHTML = '';
            list.style.display = 'none';
            return;
        }

        qrSuggestTimer = setTimeout(() => {
            list.style.display = 'flex';
            list.innerHTML = '<div class="qr-suggest-empty"><i class="fas fa-spinner fa-spin"></i> Mencari pesanan menunggu konfirmasi...</div>';

            fetch(`${QR_LOOKUP_URL}?suggest=1&q=${encodeURIComponent(trimmed)}`, {
                headers: { 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(data => {
                const orders = data.orders || [];
                if (orders.length === 0) {
                    list.innerHTML = '<div class="qr-suggest-empty">Tidak ada pesanan menunggu konfirmasi yang cocok dengan "' + trimmed.replace(/</g, '&lt;') + '".</div>';
                    return;
                }
                list.innerHTML = orders.map(o => `
                    <a href="${o.redirect_url}" class="qr-suggest-item">
                        <div>
                            <div class="qr-suggest-code">${o.order_code}</div>
                            <div class="qr-suggest-meta">${o.customer_name} &bull; ${o.table_label}</div>
                            <div style="font-size:0.68rem;color:#7A4A42">${o.total} &bull; ${o.payment_label} &bull; ${o.created_at}</div>
                        </div>
                        <i class="fas fa-chevron-right" style="color:#E62609"></i>
                    </a>
                `).join('');
            })
            .catch(() => {
                list.innerHTML = '<div class="qr-suggest-empty">Gagal memuat daftar pesanan.</div>';
            });
        }, 200);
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
