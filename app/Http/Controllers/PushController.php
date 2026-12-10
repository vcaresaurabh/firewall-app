<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Stores and removes Chrome push subscriptions sent by resources/views/partials/push.blade.php.
 */
class PushController extends Controller
{
    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048', 'url', 'starts_with:https://'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'in:aes128gcm,aesgcm'],
        ]);

        $sub = PushSubscription::updateOrCreate(
            ['endpoint_hash' => PushSubscription::hashEndpoint($data['endpoint'])],
            [
                'endpoint' => $data['endpoint'],
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
                'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            ]
        );

        return response()->json(['ok' => true, 'id' => $sub->id], $sub->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Called by the service worker when Chrome rotates a subscription (pushsubscriptionchange).
     * No CSRF token is available there, so it only replaces a subscription the server already has.
     */
    public function resubscribe(Request $request)
    {
        $data = $request->validate([
            'old' => ['required', 'string', 'max:2048'],
            'sub.endpoint' => ['required', 'string', 'max:2048', 'url', 'starts_with:https://'],
            'sub.keys.p256dh' => ['required', 'string', 'max:255'],
            'sub.keys.auth' => ['required', 'string', 'max:255'],
        ]);

        $existing = PushSubscription::where('endpoint_hash', PushSubscription::hashEndpoint($data['old']))->first();
        if (! $existing) {
            return response()->json(['ok' => false], 404);
        }

        $existing->update([
            'endpoint_hash' => PushSubscription::hashEndpoint($data['sub']['endpoint']),
            'endpoint' => $data['sub']['endpoint'],
            'public_key' => $data['sub']['keys']['p256dh'],
            'auth_token' => $data['sub']['keys']['auth'],
        ]);

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048'],
        ]);

        PushSubscription::where('endpoint_hash', PushSubscription::hashEndpoint($data['endpoint']))->delete();

        return response()->json(['ok' => true]);
    }
}
