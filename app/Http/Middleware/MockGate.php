<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Optional login gate for the private UI preview deployment.
 * Inactive unless MOCK_GATE_HASH is set in .env.
 *
 * Unlocking lasts only while the visitor stays inside the app, like a proper login:
 * - opening any page directly (typed URL, bookmark, browser history list, a link from another site
 *   or app) asks for the key again; only navigation started from a page of the app passes;
 * - every open page pings (partials/gate-presence) and sends a beacon when it is closed or left;
 * - a "left" mark that no new request follows within the grace window means the tab or browser
 *   was closed, so the next visit (new tab, history, reopened tab) asks for the key again;
 * - no request or ping for the idle limit (crash, laptop asleep) locks it as well.
 */
class MockGate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.mock_gate.hash')) {
            return $next($request);
        }

        if (self::directVisit($request) && $request->session()->get('mock_gate_ok') === true) {
            self::lock($request);
        }

        if (self::unlocked($request)) {
            self::touch($request);
            $response = $next($request);
            // Never show a gated page from the browser cache or back/forward cache after locking
            $response->headers->set('Cache-Control', 'no-store, private');

            return $response;
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Authentication required.'], 401);
        }

        $request->session()->put('mock_gate_intended', $request->fullUrl());

        return redirect()->route('gate.show');
    }

    /**
     * Whether this session is unlocked right now. Locks it (and returns false) when the last
     * page was closed or nothing has been open for the idle limit.
     */
    public static function unlocked(Request $request): bool
    {
        $session = $request->session();
        if ($session->get('mock_gate_ok') !== true) {
            return false;
        }

        $now = time();
        $seen = (int) $session->get('mock_gate_seen', 0);
        $left = (int) $session->get('mock_gate_left', 0);
        $closed = $left > 0 && $left >= $seen && $now - $left > (int) config('app.mock_gate.grace', 8);
        $idle = $seen > 0 && $now - $seen > (int) config('app.mock_gate.idle', 180);

        if ($closed || $idle) {
            self::lock($request);

            return false;
        }

        return true;
    }

    /**
     * A page opened from outside the app: typed into the address bar, a bookmark, an entry in the
     * browser's history list, or a link from another site or app. Browsers mark these navigations
     * Sec-Fetch-Site "none" / "cross-site" / "same-site"; links, buttons, forms, redirects, reloads and
     * Back/Forward inside the app are "same-origin". Browsers without Fetch Metadata fall back to the
     * Referer: a page request without one from this host counts as direct.
     */
    public static function directVisit(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        $site = $request->headers->get('Sec-Fetch-Site');
        if ($site !== null) {
            return $request->headers->get('Sec-Fetch-Mode') === 'navigate' && $site !== 'same-origin';
        }

        if (! str_contains((string) $request->headers->get('Accept'), 'text/html')) {
            return false;
        }
        $referer = (string) $request->headers->get('referer');

        return $referer === '' || parse_url($referer, PHP_URL_HOST) !== $request->getHost();
    }

    /** A page of the app is open: record it and drop any pending "left" mark. */
    public static function touch(Request $request): void
    {
        $request->session()->put('mock_gate_seen', time());
        $request->session()->forget('mock_gate_left');
    }

    public static function lock(Request $request): void
    {
        $request->session()->forget(['mock_gate_ok', 'mock_gate_seen', 'mock_gate_left']);
        $request->session()->migrate(true);
    }
}
