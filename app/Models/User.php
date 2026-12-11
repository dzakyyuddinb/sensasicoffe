<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'division',
        'is_active',
        'approval_status',
        'approved_at',
        'approved_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'kasir'], true);
    }

    // ---------- Divisi Makanan / Minuman ----------

    /** Divisi akun: 'food', 'drink', atau 'all' (semua divisi). */
    public function divisionKey(): string
    {
        return in_array($this->division, ['food', 'drink'], true) ? $this->division : 'all';
    }

    public function hasAllDivisions(): bool
    {
        return $this->divisionKey() === 'all';
    }

    /** Super Admin = admin dengan divisi "all" (akses penuh Makanan & Minuman). */
    public function isSuperAdmin(): bool
    {
        return $this->isAdmin() && $this->hasAllDivisions();
    }

    /** Apakah akun ini boleh mengakses data/pesanan bertipe $type ('food' / 'drink')? */
    public function canAccessType(?string $type): bool
    {
        return $this->hasAllDivisions() || $this->divisionKey() === ($type ?: 'food');
    }

    /** Tipe yang dibatasi akun ini (null = semua tipe). */
    public function restrictedType(): ?string
    {
        return $this->hasAllDivisions() ? null : $this->divisionKey();
    }

    public function divisionLabel(): string
    {
        return match ($this->divisionKey()) {
            'food'  => 'Makanan',
            'drink' => 'Minuman',
            default => 'Semua Divisi',
        };
    }

    /** Label singkat untuk badge: SUPER ADMIN, ADMIN • MAKANAN, KASIR • MINUMAN, dst. */
    public function getPanelLabelAttribute(): string
    {
        if ($this->isSuperAdmin()) {
            return 'SUPER ADMIN';
        }

        $role = strtoupper((string) ($this->role ?: 'kasir'));
        if ($this->hasAllDivisions()) {
            return $role;
        }

        return $role . ' • ' . strtoupper($this->divisionLabel());
    }

    /**
     * Akun yang boleh dikelola (approve/tolak/nonaktif/hapus) oleh $admin:
     * - Super Admin: semua akun Admin divisi & Kasir (kecuali dirinya & Super Admin lain)
     * - Admin divisi: hanya Kasir pada divisi yang sama
     */
    public function scopeManageableBy($query, User $admin)
    {
        if ($admin->isSuperAdmin()) {
            return $query->where('id', '!=', $admin->id)
                ->where(function ($q) {
                    $q->where('role', 'kasir')
                        ->orWhere(fn($a) => $a->where('role', 'admin')->where('division', '!=', 'all'));
                });
        }

        return $query->where('role', 'kasir')
            ->where('division', $admin->divisionKey());
    }

    public function canManageAccount(User $target): bool
    {
        if (!$this->isAdmin() || $target->id === $this->id) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return $target->isKasir() || ($target->isAdmin() && !$target->hasAllDivisions());
        }

        return $target->isKasir() && $target->divisionKey() === $this->divisionKey();
    }

    public function isApproved(): bool
    {
        return ($this->approval_status ?? 'approved') === 'approved';
    }

    public function isPendingApproval(): bool
    {
        return $this->approval_status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    public function canAccessPanel(): bool
    {
        return $this->isStaff() && $this->isApproved() && $this->is_active;
    }

    public function confirmedOrders()
    {
        return $this->hasMany(Order::class, 'confirmed_by');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
