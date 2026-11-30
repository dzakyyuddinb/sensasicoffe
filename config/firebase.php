<?php

return [
    'api_key'             => env('FIREBASE_API_KEY'),
    'auth_domain'         => env('FIREBASE_AUTH_DOMAIN'),
    'project_id'          => env('FIREBASE_PROJECT_ID'),
    'storage_bucket'      => env('FIREBASE_STORAGE_BUCKET'),
    'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID'),
    'app_id'              => env('FIREBASE_APP_ID'),
    'vapid_key'           => env('FIREBASE_VAPID_KEY'),

    // Untuk kirim push dari server (FCM HTTP v1 API):
    // Isi salah satu: string JSON langsung (cocok untuk Wasmer Secrets) atau path file JSON di lokal
    'credentials_json'    => env('FIREBASE_CREDENTIALS_JSON'),
    'credentials_path'    => env('FIREBASE_CREDENTIALS_PATH'),
];
