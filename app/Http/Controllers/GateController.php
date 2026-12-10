<?php

namespace App\Http\Controllers;

use App\Http\Middleware\MockGate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class GateController extends Controller
{
    // Two layers: a short burst limit and a longer lockout.
    private const LIMITS = [
        'minute' => ['attempts' => 5, 'decay' => 60],
        'hour' => ['attempts' => 15, 'decay' => 3600],
    ];

    public function show(Request $request)
    {
        // Typing /gate (or opening it from history) locks the vault too, like every direct visit
        if (config('app.mock_gate.hash') && MockGate::directVisit($request) && $request->session()->get('mock_gate_ok') === true) {
            MockGate::lock($request);
        }

        if (! config('app.mock_gate.hash') || MockGate::unlocked($request)) {
            return redirect()->route('firewall.index');
        }

        return view('gate');
    }

    public function attempt(Request $request)
    {
        $keys = [];
        foreach (self::LIMITS as $name => $limit) {
            $keys[$name] = "mock-gate:{$name}:".$request->ip();

            if (RateLimiter::tooManyAttempts($keys[$name], $limit['attempts'])) {
                $wait = RateLimiter::availableIn($keys[$name]);
                $when = $wait > 90 ? ceil($wait / 60).' minutes' : "{$wait} seconds";

                return back()->withErrors(['password' => "Too many attempts. Try again in {$when}."]);
            }
        }

        if (! Hash::check((string) $request->input('password'), (string) config('app.mock_gate.hash'))) {
            foreach (self::LIMITS as $name => $limit) {
                RateLimiter::hit($keys[$name], $limit['decay']);
            }
            usleep(400000); // slow down scripted guessing

            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        foreach ($keys as $key) {
            RateLimiter::clear($key);
        }
        $request->session()->regenerate();
        $request->session()->put('mock_gate_ok', true);
        MockGate::touch($request);

        return redirect()->to($request->session()->pull('mock_gate_intended', route('firewall.index')));
    }

    /**
     * Open pages ping while they stay open (partials/gate-presence). 401 means the vault locked
     * (the last page was closed, or nothing was open for the idle limit): the page goes to the gate.
     */
    public function ping(Request $request)
    {
        if (! config('app.mock_gate.hash')) {
            return response()->noContent();
        }

        if (! MockGate::unlocked($request)) {
            $back = (string) $request->headers->get('referer');
            if ($back !== '' && parse_url($back, PHP_URL_HOST) === $request->getHost()) {
                $request->session()->put('mock_gate_intended', $back);
            }

            return response()->json(['message' => 'Locked.', 'redirect' => route('gate.show')], 401);
        }

        MockGate::touch($request);

        return response()->noContent();
    }

    /**
     * Beacon from a page that is being closed or left. Moving to another page of the app cancels it
     * (that request or ping arrives within the grace window); closing the tab or browser does not.
     */
    public function leave(Request $request)
    {
        if (config('app.mock_gate.hash') && $request->session()->get('mock_gate_ok') === true) {
            $request->session()->put('mock_gate_left', time());
        }

        return response()->noContent();
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('gate.show');
    }
}
