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

    // Seconds Google keeps a notification for a device that is offline or whose Chrome is closed:
    // it is shown as soon as Chrome runs again within this time. 2419200 = 4 weeks, the most Google allows.
    'ttl' => (int) env('WEBPUSH_TTL', 2419200),

    // Icons shown in the notification
    'icon' => '/images/push/icon-192.png',
    'badge' => '/images/push/badge-72.png',

    // Companion Chrome extension (chrome-extension/): keeps desktop Chrome running in the background so
    // notifications arrive after Chrome is closed. id: the extension's ID (the unpacked one is fixed by the
    // "key" in its manifest; a Chrome Web Store listing gets its own ID). url: its Chrome Web Store page;
    // until that is set, visitors are not asked to install it.
    'extension' => [
        'id' => env('WEBPUSH_EXTENSION_ID', 'jfacgckapjcfagoecepbpkcmeknphpdh'),
        'url' => env('WEBPUSH_EXTENSION_URL'),
        // How the dashboard's "Set up alerts" card offers it on desktop Chrome:
        //   store  = "Add to Chrome" button to the Chrome Web Store page above (only once url is set)
        //   manual = download the zip + Load unpacked steps (your own / staff computers, before it is on the store)
        //   off    = never offer it
        'offer' => env('WEBPUSH_EXTENSION_OFFER', 'store'),
    ],

    // Admin panel at /admin/push (hidden with a 404 until ADMIN_PASSWORD_HASH is set; php artisan push:admin-password)
    'admin' => [
        'password_hash' => env('ADMIN_PASSWORD_HASH'),
        // Two-step login: Base32 secret for an authenticator app (php artisan push:admin-2fa). Empty = off.
        'totp_secret' => env('ADMIN_TOTP_SECRET'),
        // Seconds without activity before the admin has to log in again
        'idle' => (int) env('ADMIN_IDLE', 1800),
        // Hours after login when the admin has to log in again, active or not
        'session_hours' => (int) env('ADMIN_SESSION_HOURS', 8),
        // Address of the admin pages: /<path>/login, /<path>/push. A hard-to-guess path keeps bots away.
        'path' => trim((string) env('ADMIN_PATH', 'admin'), '/') ?: 'admin',
        // Only these IPs / ranges may open the admin (comma-separated, e.g. 203.0.113.5,10.0.0.0/8). Empty = any.
        'allowed_ips' => array_values(array_filter(array_map('trim', explode(',', (string) env('ADMIN_ALLOWED_IPS', ''))))),
        // Wrong passwords: per address, then for everyone together (spread-out attacks)
        'max_attempts_per_ip' => 5,
        'max_attempts_global' => 30,
        'lockout_minutes' => 15,
    ],
];
