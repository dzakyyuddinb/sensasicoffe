<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    private const CACHE_KEY = 'app_settings';

    public static function all_(): array
    {
        return Cache::remember(self::CACHE_KEY, 300, function () {
            if (!Schema::hasTable('settings')) {
                return [];
            }
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function get(string $key, $default = null)
    {
        $all = static::all_();
        return array_key_exists($key, $all) && $all[$key] !== null ? $all[$key] : $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        Cache::forget(self::CACHE_KEY);
    }

    // ---------- PPN ----------
    public static function taxEnabled(): bool
    {
        return (bool) (int) static::get('tax_enabled', 1);
    }

    public static function taxRate(): float
    {
        return (float) static::get('tax_rate', 10);
    }

    /**
     * Hitung PPN untuk sebuah subtotal.
     * amount  = nominal PPN yang ditagihkan (0 jika dinonaktifkan)
     * waived  = nominal PPN yang digratiskan (ditampilkan dicoret) jika dinonaktifkan
     */
    public static function calcTax(float $subtotal): array
    {
        $rate = static::taxRate();
        $enabled = static::taxEnabled();
        $nominal = round($subtotal * $rate / 100);

        return [
            'enabled' => $enabled,
            'rate'    => $rate,
            'amount'  => $enabled ? $nominal : 0,
            'waived'  => $enabled ? 0 : $nominal,
        ];
    }

    public static function tableCount(): int
    {
        return max(1, (int) static::get('table_count', 15));
    }

    // ---------- QRIS Statis GoPay Merchant (per divisi) ----------

    public static function qrisImagePath(string $type): ?string
    {
        $path = static::get("qris_{$type}_image");

        return $path ? (string) $path : null;
    }

    public static function qrisMerchantName(string $type): string
    {
        $default = 'Sensasi Coffe - ' . ($type === 'drink' ? 'Minuman' : 'Makanan');

        return (string) static::get("qris_{$type}_name", $default) ?: $default;
    }

    /** Data QRIS untuk tipe 'food' / 'drink' atau null jika admin belum mengunggah gambar. */
    public static function qris(string $type): ?array
    {
        $path = static::qrisImagePath($type);
        if (!$path) {
            return null;
        }

        return [
            'path'     => $path,
            'url'      => route('media.show', ['path' => $path]),
            'name'     => static::qrisMerchantName($type),
            'type'     => $type,
            'label'    => $type === 'drink' ? 'Minuman' : 'Makanan',
        ];
    }

    public static function hasQris(string $type): bool
    {
        return static::qrisImagePath($type) !== null;
    }
}
