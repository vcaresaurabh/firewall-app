<?php

/*
|--------------------------------------------------------------------------
| Web Push (Chrome notifications on desktop and Android)
|--------------------------------------------------------------------------
|
| Chrome delivers these through Google's push service (Firebase Cloud Messaging).
| The browser picks the push endpoint itself; the server only needs a VAPID key pair.
|
| Generate keys once:   php artisan push:vapid
| Then paste them into .env. Never commit the private key.
|
*/

return [
    // Base64url uncompressed P-256 public key (shared with the browser)
    'public_key' => env('VAPID_PUBLIC_KEY'),

    // Base64url P-256 private key (server only)
    'private_key' => env('VAPID_PRIVATE_KEY'),

    // Contact for the push service: mailto: address or https: URL
    'subject' => env('VAPID_SUBJECT', 'mailto:admin@wwwebtech.in'),

    // Seconds Google keeps a notification for a device that is offline
    'ttl' => (int) env('WEBPUSH_TTL', 86400),

    // Icons shown in the notification
    'icon' => '/images/push/icon-192.png',
    'badge' => '/images/push/badge-72.png',

    // Admin panel at /admin/push (hidden with a 404 until ADMIN_PASSWORD_HASH is set; php artisan push:admin-password)
    'admin' => [
        'password_hash' => env('ADMIN_PASSWORD_HASH'),
        // Seconds without activity before the admin has to log in again
        'idle' => (int) env('ADMIN_IDLE', 1800),
    ],
];
