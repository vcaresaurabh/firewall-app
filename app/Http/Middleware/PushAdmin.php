<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the push admin panel (separate from the vault gate, MockGate):
 *  - hidden (404) until ADMIN_PASSWORD_HASH is set, and for addresses outside ADMIN_ALLOWED_IPS
 *  - signed-in session ends after ADMIN_IDLE seconds without activity, ADMIN_SESSION_HOURS after login,
 *    and at once when the password or the two-step secret changes
 *  - security headers on every admin response
 *
 * Use as PushAdmin::class for signed-in pages and PushAdmin::class.':guest' for the login pages.
 */
class PushAdmin
{
    public const SESSION_KEYS = ['push_admin_ok', 'push_admin_seen', 'push_admin_since', 'push_admin_fp'];

    public function handle(Request $request, Closure $next, ?string $mode = null): Response
    {
        if (! config('webpush.admin.password_hash') || ! self::ipAllowed($request)) {
            abort(404);
        }

        if ($mode !== 'guest') {
            if (! self::signedIn($request)) {
                $request->session()->forget(self::SESSION_KEYS);
                if ($request->expectsJson()) {
                    return self::secure(response()->json(['message' => 'Login required.'], 401));
                }

                return redirect()->route('admin.login');
            }

            // The page's live-numbers polling is not "activity": an open, unattended tab still times out
            if (! $request->routeIs('admin.push.stats')) {
                $request->session()->put('push_admin_seen', time());
            }
        }

        return self::secure($next($request));
    }

    public static function signedIn(Request $request): bool
    {
        $s = $request->session();
        $now = time();

        return $s->get('push_admin_ok') === true
            && $now - (int) $s->get('push_admin_seen', 0) <= (int) config('webpush.admin.idle', 1800)
            && $now - (int) $s->get('push_admin_since', 0) <= 3600 * max(1, (int) config('webpush.admin.session_hours', 8))
            && hash_equals(self::fingerprint(), (string) $s->get('push_admin_fp', ''));
    }

    /** Changes whenever the password or the two-step secret changes, which ends every signed-in session. */
    public static function fingerprint(): string
    {
        return hash_hmac('sha256', (string) config('webpush.admin.password_hash').'|'.(string) config('webpush.admin.totp_secret'), (string) config('app.key'));
    }

    public static function ipAllowed(Request $request): bool
    {
        $allowed = config('webpush.admin.allowed_ips', []);

        return empty($allowed) || IpUtils::checkIp((string) $request->ip(), $allowed);
    }

    public static function secure(Response $response): Response
    {
        $h = $response->headers;
        $h->set('Cache-Control', 'no-store, private');
        $h->set('X-Robots-Tag', 'noindex, nofollow');
        $h->set('X-Frame-Options', 'DENY');
        $h->set('X-Content-Type-Options', 'nosniff');
        $h->set('Referrer-Policy', 'same-origin');
        $h->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $h->set('Content-Security-Policy', "frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'");

        return $response;
    }
}
