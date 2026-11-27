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
