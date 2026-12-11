@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('page-subtitle', $isSuperAdmin ? 'QRIS GoPay Merchant, PPN & QR meja' : 'QRIS GoPay Merchant divisi ' . auth()->user()->divisionLabel())

@section('content')
@php
    $qrisSlots = [];
    if ($canManageFood) {
        $qrisSlots[] = [
            'type'  => 'food',
            'label' => 'Makanan',
            'icon'  => 'utensils',
            'data'  => $qrisFood,
            'name'  => $qrisFoodName,
        ];
    }
    if ($canManageDrink) {
        $qrisSlots[] = [
            'type'  => 'drink',
            'label' => 'Minuman',
            'icon'  => 'mug-hot',
            'data'  => $qrisDrink,
            'name'  => $qrisDrinkName,
        ];
    }
@endphp

@foreach($qrisSlots as $slot)
    <form action="{{ route('admin.settings.qris') }}" method="POST" enctype="multipart/form-data" class="card" style="margin-bottom:0.85rem">
        @csrf @method('PUT')
        <input type="hidden" name="type" value="{{ $slot['type'] }}">

        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:0.35rem">
            <div style="font-weight:800;font-size:0.95rem">
                <i class="fas fa-qrcode" style="color:var(--primary-light)"></i>
                QRIS GoPay Merchant &bull; {{ $slot['label'] }}
            </div>
            @if($slot['data'])
                <span class="badge badge-green" style="font-size:0.65rem">Aktif</span>
            @else
                <span class="badge badge-yellow" style="font-size:0.65rem">Belum Diunggah</span>
            @endif
        </div>
        <p style="font-size:0.74rem;color:var(--text-muted);margin-bottom:0.85rem;line-height:1.45">
            Unggah gambar QRIS statis GoPay Merchant untuk pesanan <strong>{{ $slot['label'] }}</strong>. Pelanggan akan memindai gambar ini saat pembayaran QRIS.
        </p>

        @if($slot['data'])
            <div style="background:#ffffff;border-radius:12px;padding:12px;text-align:center;margin-bottom:0.85rem">
                <img src="{{ $slot['data']['url'] }}" alt="QRIS {{ $slot['label'] }}"
                     style="max-width:220px;width:100%;height:auto;border-radius:8px;display:block;margin:0 auto">
                <div style="font-size:0.74rem;font-weight:700;color:#111827;margin-top:6px">{{ $slot['data']['name'] }}</div>
            </div>
        @endif

        <div class="form-group">
            <label class="form-label">Nama Merchant (opsional)</label>
            <input type="text" name="merchant_name" class="form-control"
                   value="{{ old('type') === $slot['type'] ? old('merchant_name', $slot['name']) : $slot['name'] }}"
                   placeholder="Contoh: Sensasi Coffe - {{ $slot['label'] }}">
        </div>

        <div class="form-group">
            <label class="form-label">{{ $slot['data'] ? 'Ganti Gambar QRIS' : 'Unggah Gambar QRIS' }}</label>
            <input type="file" name="qris_image" class="form-control" accept="image/*" style="padding:6px">
            <div class="form-hint">Format JPG, PNG, atau WebP (maks. 4MB). Pastikan QRIS terlihat jelas.</div>
            @if(old('type') === $slot['type'])
                @error('qris_image') <div class="form-error">{{ $message }}</div> @enderror
            @endif
        </div>

        <div style="display:flex;gap:8px">
            <button type="submit" class="btn btn-primary" style="flex:1">
                <i class="fas fa-save"></i> Simpan QRIS {{ $slot['label'] }}
            </button>
            @if($slot['data'])
                <button type="submit" name="remove_image" value="1" class="btn btn-danger"
                        onclick="return confirm('Hapus gambar QRIS {{ $slot['label'] }}?')" title="Hapus QRIS">
                    <i class="fas fa-trash"></i>
                </button>
            @endif
        </div>
    </form>
@endforeach

@if($isSuperAdmin)
    <form action="{{ route('admin.settings.update') }}" method="POST" class="card" style="margin-bottom:0.85rem">
        @csrf @method('PUT')

        <div style="font-weight:800;font-size:0.95rem;margin-bottom:0.25rem"><i class="fas fa-percent" style="color:var(--primary-light)"></i> PPN (Global)</div>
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

        <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-save"></i> Simpan PPN</button>
    </form>

    <a href="{{ route('admin.tables') }}" class="card" style="display:flex;align-items:center;gap:12px;text-decoration:none;color:inherit">
        <span style="width:40px;height:40px;border-radius:10px;background:rgba(0,0,0,0.25);display:flex;align-items:center;justify-content:center;font-size:1.2rem"><i class="fas fa-qrcode"></i></span>
        <span style="flex:1">
            <div style="font-weight:800;font-size:0.9rem">QR Meja</div>
            <div style="font-size:0.74rem;color:var(--text-muted)">{{ $tableCount }} meja &bull; atur jumlah &amp; cetak QR</div>
        </span>
        <i class="fas fa-chevron-right" style="color:var(--text-muted)"></i>
    </a>
@endif
@endsection
