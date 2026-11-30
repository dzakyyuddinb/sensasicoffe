<?php

namespace App\Services;

use App\Models\FcmToken;
use App\Models\Order;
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
            $decoded = json_decode($rawJson, true);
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
        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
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
                Cache::put($cacheKey, $accessToken, max(60, $expiresIn - 300));
                return $accessToken;
            }
        } catch (\Throwable $e) {
            Log::warning('FCM OAuth exception: ' . $e->getMessage());
        }

        return null;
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

            $tokens = FcmToken::query()
                ->whereHas('user', fn($q) => $q
                    ->where('role', 'kasir')
                    ->where('is_active', true)
                    ->where('approval_status', 'approved')
                )
                ->get();

            if ($tokens->isEmpty()) {
                return 0;
            }

            $sa = $this->getServiceAccount();
            $projectId = config('firebase.project_id') ?: ($sa['project_id'] ?? null);
            $accessToken = $this->getAccessToken();
            if (!$projectId || !$accessToken) {
                return 0;
            }

            $orderUrl = route('admin.orders.show', $order);
            $payText = $order->isPaid() ? $order->payment_method_label . ' Lunas' : 'Tunai (Bayar di Kasir)';
            $title = 'Pesanan Baru • ' . $order->table_label;
            $body = "{$order->customer_name} ({$order->order_code}) — {$order->formatted_total} • {$payText}";
            $endpoint = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

            $sent = 0;
            foreach ($tokens as $fcmToken) {
                $payload = [
                    'message' => [
                        'token' => $fcmToken->token,
                        'notification' => [
                            'title' => $title,
                            'body'  => $body,
                        ],
                        'data' => [
                            'order_id'   => (string) $order->id,
                            'order_code' => $order->order_code,
                            'url'        => $orderUrl,
                        ],
                        'webpush' => [
                            'headers' => [
                                'Urgency' => 'high',
                            ],
                            'notification' => [
                                'icon'               => url('/images/logo.png'),
                                'badge'              => url('/images/logo.png'),
                                'vibrate'            => [250, 100, 250, 100, 300],
                                'requireInteraction' => true,
                                'renotify'           => true,
                                'tag'                => 'order-' . $order->order_code,
                            ],
                            'fcm_options' => [
                                'link' => $orderUrl,
                            ],
                        ],
                    ],
                ];

                $resp = Http::withToken($accessToken)
                    ->timeout(6)
                    ->post($endpoint, $payload);

                if ($resp->successful()) {
                    $sent++;
                    $fcmToken->update(['last_used_at' => now()]);
                } else {
                    $errStatus = $resp->json('error.status');
                    $errCode = $resp->json('error.details.0.errorCode');
                    // Hapus token yang sudah tidak valid/unregistered agar database tetap bersih
                    if ($resp->status() === 404 || in_array($errCode, ['UNREGISTERED', 'INVALID_ARGUMENT'], true) || $errStatus === 'NOT_FOUND') {
                        $fcmToken->delete();
                    } else {
                        Log::warning('FCM send failed: ' . $resp->body());
                    }
                }
            }

            return $sent;
        } catch (\Throwable $e) {
            Log::warning('FCM notifyNewOrder skipped: ' . $e->getMessage());
            return 0;
        }
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
