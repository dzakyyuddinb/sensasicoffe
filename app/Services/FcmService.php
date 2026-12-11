<?php

namespace App\Services;

use App\Models\FcmToken;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    public static function isWebPushConfigured(): bool
    {
        return !empty(config('firebase.api_key'))
            && !empty(config('firebase.project_id'))
            && !empty(config('firebase.messaging_sender_id'))
            && !empty(config('firebase.app_id'))
            && !empty(config('firebase.vapid_key'));
    }

    public function getServiceAccount(): ?array
    {
        $rawJson = config('firebase.credentials_json');
        if (!empty($rawJson)) {
            $decoded = json_decode(trim((string) $rawJson), true);
            if (is_array($decoded) && !empty($decoded['client_email']) && !empty($decoded['private_key'])) {
                return $decoded;
            }
        }

        $path = config('firebase.credentials_path');
        if (!empty($path)) {
            $resolved = str_starts_with($path, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $path)
                ? $path
                : base_path($path);
            if (is_file($resolved)) {
                $decoded = json_decode((string) file_get_contents($resolved), true);
                if (is_array($decoded) && !empty($decoded['client_email']) && !empty($decoded['private_key'])) {
                    return $decoded;
                }
            }
        }

        return null;
    }

    public function isServerConfigured(): bool
    {
        $sa = $this->getServiceAccount();
        $projectId = config('firebase.project_id') ?: ($sa['project_id'] ?? null);
        return !empty($projectId) && $sa !== null;
    }

    /**
     * Dapatkan OAuth2 Access Token Google memakai JWT RS256 (tanpa package tambahan).
     */
    public function getAccessToken(): ?string
    {
        $sa = $this->getServiceAccount();
        if (!$sa) {
            return null;
        }

        $cacheKey = 'fcm_oauth_token_' . md5($sa['client_email']);
        try {
            $cached = Cache::get($cacheKey);
            if (is_string($cached) && $cached !== '') {
                return $cached;
            }
        } catch (\Throwable $e) {
            // Lanjutkan tanpa cache jika store cache sementara tidak tersedia
        }

        try {
            $now = time();
            $header = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $claim = $this->base64UrlEncode(json_encode([
                'iss'   => $sa['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud'   => $sa['token_uri'] ?? 'https://oauth2.googleapis.com/token',
                'iat'   => $now,
                'exp'   => $now + 3600,
            ]));

            $signingInput = $header . '.' . $claim;
            $privateKey = str_replace('\\n', "\n", $sa['private_key']);
            $signature = '';
            if (!openssl_sign($signingInput, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
                Log::warning('FCM: openssl_sign failed while minting OAuth2 JWT');
                return null;
            }

            $jwt = $signingInput . '.' . $this->base64UrlEncode($signature);

            $response = Http::asForm()
                ->timeout(8)
                ->post($sa['token_uri'] ?? 'https://oauth2.googleapis.com/token', [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion'  => $jwt,
                ]);

            if (!$response->successful()) {
                Log::warning('FCM OAuth token error: ' . $response->body());
                return null;
            }

            $accessToken = $response->json('access_token');
            $expiresIn = (int) $response->json('expires_in', 3600);
            if ($accessToken) {
                try {
                    Cache::put($cacheKey, $accessToken, max(60, $expiresIn - 300));
                } catch (\Throwable $e) {
                    // Abaikan kegagalan cache
                }
                return $accessToken;
            }
        } catch (\Throwable $e) {
            Log::warning('FCM OAuth exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Kirim pesan FCM data-only (anti-dobel di Service Worker) ke kumpulan FcmToken.
     *
     * @param  Collection<int, FcmToken>  $tokens
     * @param  array<string, string>      $data
     * @return array{sent: int, failed: int, error: ?string}
     */
    public function sendToTokens(Collection $tokens, array $data): array
    {
        if (!$this->isServerConfigured()) {
            return ['sent' => 0, 'failed' => 0, 'error' => 'Service Account Firebase belum terkonfigurasi di server.'];
        }

        if ($tokens->isEmpty()) {
            return ['sent' => 0, 'failed' => 0, 'error' => 'Belum ada perangkat kasir yang terdaftar untuk Push Notifikasi.'];
        }

        $sa = $this->getServiceAccount();
        $projectId = config('firebase.project_id') ?: ($sa['project_id'] ?? null);
        $accessToken = $this->getAccessToken();
        if (!$projectId || !$accessToken) {
            return ['sent' => 0, 'failed' => $tokens->count(), 'error' => 'Gagal mendapatkan OAuth2 access token dari Google Firebase.'];
        }

        // Semua nilai di FCM `data` wajib bertipe string
        $stringData = [];
        foreach ($data as $k => $v) {
            $stringData[(string) $k] = (string) $v;
        }

        $endpoint = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
        $sent = 0;
        $failed = 0;
        $lastError = null;

        foreach ($tokens as $fcmToken) {
            $payload = [
                'message' => [
                    'token'   => $fcmToken->token,
                    'data'    => $stringData,
                    'webpush' => [
                        'headers' => [
                            'Urgency' => 'high',
                            'TTL'     => '300',
                        ],
                        'fcm_options' => [
                            'link' => $stringData['url'] ?? url('/admin/orders'),
                        ],
                    ],
                ],
            ];

            $resp = Http::withToken($accessToken)
                ->timeout(8)
                ->post($endpoint, $payload);

            if ($resp->successful()) {
                $sent++;
                $fcmToken->update(['last_used_at' => now()]);
            } else {
                $failed++;
                $errStatus = $resp->json('error.status');
                $errCode = $resp->json('error.details.0.errorCode');
                $lastError = $resp->json('error.message') ?? ('HTTP ' . $resp->status());

                // Hapus token yang sudah tidak valid/unregistered agar database tetap bersih
                if ($resp->status() === 404 || in_array($errCode, ['UNREGISTERED', 'INVALID_ARGUMENT'], true) || $errStatus === 'NOT_FOUND') {
                    $fcmToken->delete();
                } else {
                    Log::warning('FCM send failed: ' . $resp->body());
                }
            }
        }

        return ['sent' => $sent, 'failed' => $failed, 'error' => $sent > 0 ? null : $lastError];
    }

    /**
     * Kirim push notification FCM HTTP v1 ke semua perangkat Kasir aktif saat pesanan masuk.
     */
    public function notifyNewOrder(Order $order): int
    {
        try {
            if (!$this->isServerConfigured()) {
                return 0;
            }

            // Hanya kasir pada divisi yang sama dengan pesanan (Makanan / Minuman); kasir divisi "all" menerima semua
            $orderType = $order->order_type ?: 'food';
            $tokens = FcmToken::query()
                ->whereHas('user', fn($q) => $q
                    ->where('role', 'kasir')
                    ->where('is_active', true)
                    ->where('approval_status', 'approved')
                    ->whereIn('division', [$orderType, 'all'])
                )
                ->get();

            $orderUrl = route('admin.orders.show', $order);
            $payText = $order->payment_state_label;

            $result = $this->sendToTokens($tokens, [
                'title'      => 'Pesanan Baru ' . ($orderType === 'drink' ? 'Minuman' : 'Makanan') . ' • ' . $order->table_label,
                'body'       => "{$order->customer_name} ({$order->order_code}) — {$order->formatted_total} • {$payText}",
                'order_id'   => (string) $order->id,
                'order_code' => $order->order_code,
                'tag'        => 'order-' . $order->order_code,
                'url'        => $orderUrl,
            ]);

            return $result['sent'];
        } catch (\Throwable $e) {
            Log::warning('FCM notifyNewOrder skipped: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Kirim push notifikasi uji coba ke perangkat milik user kasir yang sedang login.
     *
     * @return array{sent: int, failed: int, error: ?string}
     */
    public function sendTestToUser(User $user): array
    {
        $tokens = $user->fcmTokens()->get();
        return $this->sendToTokens($tokens, [
            'title'      => 'Tes Push Notifikasi • Sensasi Coffe',
            'body'       => 'Notifikasi Firebase FCM aktif! Pesanan baru akan langsung muncul di perangkat ini (' . now()->format('H:i:s') . ' WIB).',
            'order_id'   => '',
            'order_code' => 'TEST-' . now()->format('His'),
            'tag'        => 'fcm-test-' . time(),
            'url'        => route('admin.orders.index'),
        ]);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
