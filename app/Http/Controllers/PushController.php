<?php

namespace App\Http\Controllers;

use App\Models\PushDelivery;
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
            'mobile' => ['nullable', 'boolean'],
            'installed' => ['nullable', 'boolean'],
            'background' => ['nullable', 'boolean'],
        ]);

        $ua = (string) $request->userAgent();
        $agent = PushSubscription::describeAgent($ua);
        $hash = PushSubscription::hashEndpoint($data['endpoint']);
        $existing = PushSubscription::where('endpoint_hash', $hash)->first();
        $mobile = $request->has('mobile')
            ? $request->boolean('mobile')
            : in_array($agent['os'], ['Android', 'iOS'], true);

        $sub = PushSubscription::updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'endpoint' => $data['endpoint'],
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
                'user_agent' => Str::limit($ua, 500, ''),
                'platform' => $mobile ? 'mobile' : 'desktop',
                'os' => $agent['os'],
                'browser' => $agent['browser'],
                // The browser tab and the Chrome shortcut share one subscription: once opened as a shortcut, keep the mark
                'installed' => ($existing?->installed ?? false) || $request->boolean('installed'),
                // Reported on every visit, so removing the extension clears it again
                'background' => $request->has('background') ? $request->boolean('background') : ($existing?->background ?? false),
                'last_seen_at' => now(),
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

    /**
     * The service worker reports that a notification was shown ("delivered") or clicked on this device.
     * It sends its own subscription endpoint, a secret only that browser and this server know, so
     * receipts cannot be faked for other devices. No CSRF token is available there (see bootstrap/app.php).
     */
    public function receipt(Request $request)
    {
        $data = $request->validate([
            'm' => ['required', 'integer'],
            'e' => ['required', 'string', 'max:2048'],
            't' => ['required', 'in:delivered,clicked'],
        ]);

        $sub = PushSubscription::where('endpoint_hash', PushSubscription::hashEndpoint($data['e']))->first();
        if (! $sub) {
            return response()->json(['ok' => false], 404);
        }

        $delivery = PushDelivery::where('push_message_id', $data['m'])->where('push_subscription_id', $sub->id)->first();
        if (! $delivery) {
            return response()->json(['ok' => false], 404);
        }

        $now = now();
        if ($data['t'] === 'clicked') {
            $delivery->clicked_at ??= $now;
        }
        // A click also proves it was shown
        $delivery->delivered_at ??= $now;
        $delivery->save();
        $sub->forceFill(['last_delivered_at' => $now, 'last_seen_at' => $sub->last_seen_at ?? $now])->save();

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
