<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FcmToken;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FcmController extends Controller
{
    /**
     * Sajikan firebase-messaging-sw.js secara dinamis agar config diambil dari .env / Secrets.
     */
    public function serviceWorker()
    {
        $cfg = [
            'apiKey'            => config('firebase.api_key'),
            'authDomain'        => config('firebase.auth_domain'),
            'projectId'         => config('firebase.project_id'),
            'storageBucket'     => config('firebase.storage_bucket'),
            'messagingSenderId' => config('firebase.messaging_sender_id'),
            'appId'             => config('firebase.app_id'),
        ];

        $configured = FcmService::isWebPushConfigured();
        $jsonCfg = json_encode($cfg);

        $js = <<<JS
importScripts('https://www.gstatic.com/firebasejs/10.14.1/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.14.1/firebase-messaging-compat.js');

const firebaseConfig = {$jsonCfg};

if ({$this->jsBool($configured)}) {
    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();

    messaging.onBackgroundMessage((payload) => {
        const d = payload.data || {};
        const title = d.title || payload.notification?.title || 'Pesanan Baru - Sensasi Coffe';
        const options = {
            body: d.body || payload.notification?.body || 'Ada pesanan baru masuk ke kasir.',
            icon: '/images/logo.png',
            badge: '/images/logo.png',
            vibrate: [250, 100, 250, 100, 300],
            requireInteraction: true,
            renotify: true,
            tag: d.tag || ('order-' + (d.order_code || Date.now())),
            data: { url: d.url || '/admin/orders' },
        };
        return self.registration.showNotification(title, options);
    });
}

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = event.notification?.data?.url || '/admin/orders';
    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
            for (const client of windowClients) {
                if ('focus' in client && client.url.includes('/admin')) {
                    client.navigate(targetUrl);
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
JS;

        return response($js, 200, [
            'Content-Type'           => 'application/javascript; charset=utf-8',
            'Cache-Control'          => 'no-cache, no-store, must-revalidate',
            'Service-Worker-Allowed' => '/',
        ]);
    }

    public function storeToken(Request $request)
    {
        $validated = $request->validate([
            'token'        => 'required|string|max:512',
            'device_label' => 'nullable|string|max:150',
        ]);

        FcmToken::updateOrCreate(
            ['token' => $validated['token']],
            [
                'user_id'      => Auth::id(),
                'device_label' => $validated['device_label'] ?? substr((string) $request->userAgent(), 0, 150),
                'last_used_at' => now(),
            ]
        );

        return response()->json(['saved' => true]);
    }

    public function destroyToken(Request $request)
    {
        $token = (string) $request->input('token', '');
        if ($token !== '') {
            FcmToken::where('user_id', Auth::id())->where('token', $token)->delete();
        }
        return response()->json(['deleted' => true]);
    }

    public function sendTest(Request $request, FcmService $fcm)
    {
        $user = Auth::user();
        $result = $fcm->sendTestToUser($user);

        if ($result['sent'] > 0) {
            return response()->json([
                'ok'      => true,
                'sent'    => $result['sent'],
                'message' => "Tes Push FCM terkirim ke {$result['sent']} perangkat!",
            ]);
        }

        return response()->json([
            'ok'      => false,
            'sent'    => 0,
            'message' => $result['error'] ?? 'Gagal mengirim tes push notifikasi.',
        ], 422);
    }

    private function jsBool(bool $val): string
    {
        return $val ? 'true' : 'false';
    }
}
