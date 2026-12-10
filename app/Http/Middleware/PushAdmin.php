<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protects the push admin panel. Separate from the vault gate (MockGate):
 * its own password (ADMIN_PASSWORD_HASH) and a session that ends after the idle limit.
 */
class PushAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('webpush.admin.password_hash')) {
            abort(404);
        }

        $session = $request->session();
        $seen = (int) $session->get('push_admin_seen', 0);
        $idle = (int) config('webpush.admin.idle', 1800);

        if ($session->get('push_admin_ok') !== true || time() - $seen > $idle) {
            $session->forget(['push_admin_ok', 'push_admin_seen']);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Login required.'], 401);
            }

            return redirect()->route('admin.login');
        }

        $session->put('push_admin_seen', time());
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
