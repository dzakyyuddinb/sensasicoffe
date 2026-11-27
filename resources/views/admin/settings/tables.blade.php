@extends('layouts.admin')

@section('title', 'QR Meja')
@section('page-title', 'QR Meja')
@section('page-subtitle', 'Cetak QR untuk ditempel di meja')

@push('styles')
<style>
    .qr-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; }
    .qr-card { background: #fff; color: #2B0A06; border-radius: 12px; padding: 0.75rem; text-align: center; page-break-inside: avoid; }
    .qr-card .qr-box { display: flex; justify-content: center; margin: 6px 0; }
    .qr-card .qr-box img, .qr-card .qr-box canvas { max-width: 100%; height: auto !important; }
    .qr-title { font-weight: 800; font-size: 1.05rem; color: #5C0D0C; }
    .qr-brand { font-size: 0.68rem; font-weight: 700; letter-spacing: .5px; color: #7A4A42; }
    .qr-url { font-size: 0.55rem; color: #7A4A42; word-break: break-all; margin-top: 4px; }
    .qr-dl { margin-top: 6px; font-size: 0.7rem; background: #5C0D0C; color: #fff; border: none; border-radius: 6px; padding: 4px 10px; font-family: inherit; font-weight: 700; cursor: pointer; }
    @media print {
        body { background: #fff !important; }
        .admin-topbar, .admin-bottom-nav, .page-header, .no-print, .flash { display: none !important; }
        .admin-shell { max-width: none !important; box-shadow: none !important; border: none !important; background: #fff !important; }
        .page-content { padding: 0 !important; }
        .qr-grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .qr-card { border: 1px solid #ccc; }
        .qr-dl { display: none; }
    }
</style>
@endpush

@section('content')
<form action="{{ route('admin.tables.update') }}" method="POST" class="card no-print" style="display:flex;gap:8px;align-items:flex-end">
    @csrf @method('PUT')
    <div style="flex:1">
        <label class="form-label">Jumlah meja</label>
        <input type="number" name="table_count" class="form-control" min="1" max="200" value="{{ old('table_count', $tableCount) }}" required>
        @error('table_count') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
</form>

<div class="card no-print" style="font-size:0.75rem;line-height:1.5">
    <i class="fas fa-circle-info" style="color:var(--primary-light)"></i>
    Alamat di dalam QR mengikuti alamat website yang sedang Anda buka sekarang.
    <strong>Buka halaman ini dari domain asli saat hosting sudah siap</strong>, baru cetak QR-nya.
    <div style="margin-top:4px;color:var(--text-muted)">Contoh alamat QR: <span id="sample-url"></span></div>
</div>

<button type="button" class="btn btn-outline no-print" onclick="window.print()" style="margin-bottom:0.85rem;width:100%">
    <i class="fas fa-print"></i> Cetak Semua QR
</button>

<div class="qr-grid">
    @for($i = 1; $i <= $tableCount; $i++)
        <div class="qr-card">
            <div class="qr-brand">SENSASI COFFE</div>
            <div class="qr-title">Meja {{ $i }}</div>
            <div class="qr-box" id="qr-{{ $i }}" data-url="{{ url('/meja/' . $i) }}"></div>
            <div style="font-size:0.62rem;color:#7A4A42">Scan untuk memesan</div>
            <div class="qr-url">{{ url('/meja/' . $i) }}</div>
            <button type="button" class="qr-dl" data-n="{{ $i }}"><i class="fas fa-download"></i> Unduh</button>
        </div>
    @endfor
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.getElementById('sample-url').textContent = '{{ url('/meja/1') }}';
    document.querySelectorAll('.qr-box').forEach(el => {
        new QRCode(el, { text: el.dataset.url, width: 160, height: 160, colorDark: '#5C0D0C', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
    });
    document.querySelectorAll('.qr-dl').forEach(btn => {
        btn.addEventListener('click', () => {
            const box = document.getElementById('qr-' + btn.dataset.n);
            const canvas = box.querySelector('canvas');
            const a = document.createElement('a');
            a.download = 'qr-meja-' + btn.dataset.n + '.png';
            a.href = canvas ? canvas.toDataURL('image/png') : box.querySelector('img').src;
            a.click();
        });
    });
</script>
@endpush