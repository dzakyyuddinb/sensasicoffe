<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    /** Batas waktu bayar untuk QRIS / Transfer Bank (menit) */
    public const PAYMENT_TIMEOUT_MINUTES = 15;

    protected $fillable = [
        'order_code',
        'receipt_token',
        'order_type',
        'stock_deducted',
        'customer_name',
        'customer_phone',
        'customer_email',
        'table_number',
        'status',
        'payment_method',
        'payment_status',
        'subtotal',
        'tax',
        'tax_rate',
        'tax_enabled',
        'total_amount',
        'notes',
        'midtrans_snap_token',
        'midtrans_transaction_id',
        'midtrans_response',
        'paid_at',
        'queued_at',
        'confirmed_at',
        'served_at',
        'confirmed_by',
        'payment_proof',
        'payment_submitted_at',
        'paid_confirmed_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_enabled' => 'boolean',
        'total_amount' => 'decimal:2',
        'midtrans_response' => 'array',
        'paid_at' => 'datetime',
        'queued_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'served_at' => 'datetime',
        'payment_submitted_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->receipt_token)) {
                $order->receipt_token = Str::random(40);
            }
        });

        // Kembalikan stok jika pesanan dibatalkan / pembayaran gagal
        static::updated(function (Order $order) {
            if ($order->stock_deducted
                && ($order->status === 'cancelled' || $order->payment_status === 'failed')) {
                $order->restoreStock();
            }
        });
    }

    public function restoreStock(): void
    {
        DB::transaction(function () {
            foreach ($this->items as $item) {
                if ($item->menu_id) {
                    Menu::where('id', $item->menu_id)->increment('stock', $item->quantity);
                }
            }
            $this->forceFill(['stock_deducted' => false])->saveQuietly();
        });
    }

    /** Kurangi stok lagi (dipakai bila pembayaran masuk setelah pesanan sempat kedaluwarsa) */
    public function deductStock(): void
    {
        DB::transaction(function () {
            foreach ($this->items as $item) {
                if (!$item->menu_id) {
                    continue;
                }
                $menu = Menu::lockForUpdate()->find($item->menu_id);
                if ($menu) {
                    $menu->update(['stock' => max(0, $menu->stock - $item->quantity)]);
                }
            }
            $this->forceFill(['stock_deducted' => true])->saveQuietly();
        });
    }

    // ---------- Alur pembayaran ----------

    /** Pesanan yang sudah masuk ke kasir */
    public function scopeVisibleToCashier($query)
    {
        return $query->whereNotNull('queued_at');
    }

    /** Batasi pesanan sesuai divisi akun (Makanan / Minuman). Super Admin / divisi "all" melihat semua. */
    public function scopeForDivision($query, User $user)
    {
        $type = $user->restrictedType();

        return $type ? $query->where('order_type', $type) : $query;
    }

    /** Label kondisi pembayaran untuk kasir. */
    public function getPaymentStateLabelAttribute(): string
    {
        if ($this->isPaid()) {
            return $this->payment_method_label . ' Lunas';
        }

        if ($this->payment_method === 'qris') {
            return 'QRIS • Menunggu Verifikasi';
        }

        return 'Tunai (Belum Bayar)';
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        return $this->payment_proof
            ? route('media.show', ['path' => $this->payment_proof])
            : null;
    }

    /**
     * QRIS statis GoPay Merchant: customer menekan "Saya Sudah Bayar".
     * Pesanan masuk ke antrean kasir divisi terkait untuk diverifikasi.
     */
    public function submitStaticQrisPayment(?string $proofPath = null): void
    {
        $this->update([
            'payment_status'       => 'pending',
            'payment_submitted_at' => now(),
            'queued_at'            => $this->queued_at ?? now(),
            'payment_proof'        => $proofPath ?: $this->payment_proof,
        ]);
    }

    /** Kasir memastikan dana masuk (Tunai / QRIS statis) sehingga pesanan berstatus Lunas. */
    public function markPaidByCashier(?int $userId = null): void
    {
        $this->update([
            'payment_status'    => 'paid',
            'paid_at'           => now(),
            'queued_at'         => $this->queued_at ?? now(),
            'paid_confirmed_by' => $userId,
        ]);
    }

    public function isQueued(): bool
    {
        return $this->queued_at !== null;
    }

    public function isAwaitingPayment(): bool
    {
        return $this->payment_method !== 'cash'
            && $this->queued_at === null
            && !in_array($this->status, ['cancelled'], true)
            && $this->payment_status !== 'paid';
    }

    public function paymentDeadline(): \Illuminate\Support\Carbon
    {
        return $this->created_at->copy()->addMinutes(self::PAYMENT_TIMEOUT_MINUTES);
    }

    /** Batalkan pesanan QRIS/Transfer yang tidak dibayar dalam batas waktu (stok otomatis kembali) */
    public static function expireUnpaid(): int
    {
        $orders = static::where('payment_method', '!=', 'cash')
            ->whereIn('payment_status', ['unpaid', 'pending'])
            ->where('status', '!=', 'cancelled')
            ->whereNull('queued_at')
            ->where('created_at', '<', now()->subMinutes(self::PAYMENT_TIMEOUT_MINUTES))
            ->get();

        foreach ($orders as $order) {
            $order->update(['status' => 'cancelled', 'payment_status' => 'failed']);
        }

        return $orders->count();
    }

    /** Tandai sudah lunas via Midtrans dan masukkan ke antrean kasir */
    public function markPaidOnline(string $transactionId, $response): void
    {
        $wasCancelled = $this->status === 'cancelled';
        $wasQueued = $this->queued_at !== null;

        $this->update([
            'payment_status'          => 'paid',
            'midtrans_transaction_id' => $transactionId,
            'midtrans_response'       => $response,
            'paid_at'                 => now(),
            'queued_at'               => $this->queued_at ?? now(),
            'status'                  => $wasCancelled ? 'pending' : $this->status,
        ]);

        // Pembayaran masuk setelah pesanan sempat dibatalkan karena waktu habis
        if ($wasCancelled && !$this->stock_deducted) {
            $this->load('items');
            $this->deductStock();
        }

        if (!$wasQueued) {
            app(\App\Services\FcmService::class)->notifyNewOrder($this);
        }
    }

    public function getTaxWaivedAmountAttribute(): float
    {
        if ($this->tax_enabled) {
            return 0;
        }
        return round($this->subtotal * $this->tax_rate / 100);
    }

    public function getReceiptUrlAttribute(): string
    {
        return route('customer.receipt', $this->receipt_token);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function confirmedByUser()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    // Status helpers
    public function isPending(): bool    { return $this->status === 'pending'; }
    public function isConfirmed(): bool  { return $this->status === 'confirmed'; }
    public function isPreparing(): bool  { return $this->status === 'preparing'; }
    public function isServed(): bool     { return $this->status === 'served'; }
    public function isCompleted(): bool  { return $this->status === 'completed'; }
    public function isCancelled(): bool  { return $this->status === 'cancelled'; }
    public function isPaid(): bool       { return $this->payment_status === 'paid'; }

    public function getStatusLabelAttribute(): string
    {
        if ($this->status === 'pending' && $this->isAwaitingPayment()) {
            return 'Menunggu Pembayaran';
        }

        return match($this->status) {
            'pending'   => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'preparing' => 'Sedang Disiapkan',
            'served'    => 'Sudah Dihidangkan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'yellow',
            'confirmed' => 'blue',
            'preparing' => 'orange',
            'served'    => 'green',
            'completed' => 'gray',
            'cancelled' => 'red',
            default     => 'gray',
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'qris'          => 'QRIS',
            'cash'          => 'Tunai',
            'bank_transfer' => 'Transfer Bank',
            default         => ucfirst($this->payment_method ?? '-'),
        };
    }

    public function getTableLabelAttribute(): string
    {
        $t = trim((string) $this->table_number);
        if ($t === '') {
            return '-';
        }
        return ctype_digit($t) ? 'Meja ' . $t : $t;
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    // Generate unique order code (acak 4 karakter agar tidak pernah bentrok di Midtrans antara lokal & production)
    public static function generateOrderCode(): string
    {
        $date = now()->format('Ymd');
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

        do {
            $suffix = '';
            for ($i = 0; $i < 4; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $code = 'ORD-' . $date . '-' . $suffix;
        } while (static::where('order_code', $code)->exists());

        return $code;
    }
}
