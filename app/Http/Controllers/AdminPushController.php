<?php

namespace App\Http\Controllers;

use App\Models\PushMessage;
use App\Models\PushSubscription;
use App\Services\PushSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * Admin panel for Chrome push notifications: /admin/push
 */
class AdminPushController extends Controller
{
    public function loginForm(Request $request)
    {
        if (! config('webpush.admin.password_hash')) {
            abort(404);
        }
        if ($request->session()->get('push_admin_ok') === true) {
            return redirect()->route('admin.push');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $hash = (string) config('webpush.admin.password_hash');
        if ($hash === '') {
            abort(404);
        }

        $key = 'push-admin-login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 8)) {
            $wait = (int) ceil(RateLimiter::availableIn($key) / 60);

            return back()->withErrors(['password' => "Too many attempts. Try again in {$wait} minute(s)."]);
        }

        if (! Hash::check((string) $request->input('password'), $hash)) {
            RateLimiter::hit($key, 900);
            usleep(400000);

            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put(['push_admin_ok' => true, 'push_admin_seen' => time()]);

        return redirect()->route('admin.push');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['push_admin_ok', 'push_admin_seen']);
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function index()
    {
        $counts = [
            'all' => PushSubscription::count(),
            'mobile' => PushSubscription::where('platform', 'mobile')->count(),
            'desktop' => PushSubscription::where('platform', 'desktop')->count(),
            'installed' => PushSubscription::where('installed', true)->count(),
        ];

        return view('admin.push', [
            'counts' => $counts,
            'devices' => PushSubscription::orderByDesc('last_seen_at')->orderByDesc('id')->limit(300)->get(),
            'messages' => PushMessage::latest()->limit(25)->get(),
            'problem' => PushSender::problem(),
            'siteUrl' => url('/'),
        ]);
    }

    public function send(Request $request, PushSender $sender)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:240'],
            'url' => ['nullable', 'string', 'max:500', 'regex:#^/(?!/)#'],
            'tag' => ['nullable', 'string', 'max:40', 'alpha_dash'],
            'target' => ['required', 'string', Rule::in(['all', 'mobile', 'desktop', 'installed', 'device'])],
            'device_id' => ['nullable', 'required_if:target,device', 'integer', 'exists:push_subscriptions,id'],
        ], [
            'url.regex' => 'Use a page on this site, starting with / (for example /dashboard).',
        ]);

        $target = $data['target'] === 'device' ? 'device:'.$data['device_id'] : $data['target'];

        return $this->dispatchSend($sender, $data, $target);
    }

    public function test(PushSubscription $device, PushSender $sender)
    {
        return $this->dispatchSend($sender, [
            'title' => 'Wwwebtech test notification',
            'body' => 'Notifications are working on this device.',
            'url' => '/',
            'tag' => 'test',
        ], 'device:'.$device->id);
    }

    public function destroy(PushSubscription $device)
    {
        $device->delete();

        return back()->with('status', 'Device removed. It will stop receiving notifications until it allows them again.');
    }

    private function dispatchSend(PushSender $sender, array $data, string $target)
    {
        try {
            $r = $sender->send($data, PushSubscription::forTarget($target), $target);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['send' => $e->getMessage()]);
        }

        if ($r['sent'] + $r['removed'] + $r['failed'] === 0) {
            return back()->withInput()->withErrors(['send' => 'No devices match that target yet.']);
        }

        $msg = "Sent to {$r['sent']} device(s).";
        if ($r['removed']) {
            $msg .= " {$r['removed']} device(s) had turned notifications off and were removed.";
        }
        if ($r['failed']) {
            $msg .= " {$r['failed']} failed: ".implode('; ', $r['errors']);
        }

        // Nothing delivered: show it as a warning, not a success
        if ($r['sent'] === 0) {
            return back()->withInput()->withErrors(['send' => $msg]);
        }

        return back()->with('status', $msg);
    }
}
