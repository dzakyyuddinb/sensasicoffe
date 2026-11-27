@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'PPN dan QR meja')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="card">
    @csrf @method('PUT')

    <div style="font-weight:800;font-size:0.95rem;margin-bottom:0.25rem"><i class="fas fa-percent" style="color:var(--primary-light)"></i> PPN</div>
    <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.85rem;line-height:1.4">
        Jika dinonaktifkan, baris PPN tetap tampil di keranjang, checkout, dan struk, tetapi nominalnya dicoret dan tertulis <strong>Gratis</strong>.
    </p>

    <label style="display:flex;align-items:center;gap:10px;font-size:0.85rem;cursor:pointer;margin-bottom:0.85rem">
        <input type="checkbox" name="tax_enabled" value="1" style="accent-color:#5C0D0C;width:18px;height:18px" {{ old('tax_enabled', $taxEnabled) ? 'checked' : '' }}>
        <span>Aktifkan PPN pada transaksi</span>
    </label>

    <div class="form-group">
        <label class="form-label">Persentase PPN (%)</label>
        <input type="number" name="tax_rate" class="form-control" min="0" max="100" step="0.01" value="{{ old('tax_rate', rtrim(rtrim(number_format($taxRate, 2, '.', ''), '0'), '.')) }}" required>
        @error('tax_rate') <div class="form-error">{{ $message }}</div> @enderror
        <div class="form-hint">Berlaku untuk pesanan baru. Pesanan lama tidak berubah.</div>
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-save"></i> Simpan</button>
</form>

<a href="{{ route('admin.tables') }}" class="card" style="display:flex;align-items:center;gap:12px;text-decoration:none;color:inherit">
    <span style="width:40px;height:40px;border-radius:10px;background:rgba(0,0,0,0.25);display:flex;align-items:center;justify-content:center;font-size:1.2rem"><i class="fas fa-qrcode"></i></span>
    <span style="flex:1">
        <div style="font-weight:800;font-size:0.9rem">QR Meja</div>
        <div style="font-size:0.74rem;color:var(--text-muted)">{{ $tableCount }} meja &bull; atur jumlah &amp; cetak QR</div>
    </span>
    <i class="fas fa-chevron-right" style="color:var(--text-muted)"></i>
</a>
@endsection