<?php

namespace App\Http\Controllers;

use App\Http\Middleware\PushAdmin;
use App\Models\AdminLoginAttempt;
use App\Models\PushMessage;
use App\Models\PushSubscription;
use App\Services\PushSender;
use App\Support\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Admin panel for Chrome push notifications: /admin/push
 */
class AdminPushController extends Controller
{
    public function loginForm(Request $request)
    {
        if (PushAdmin::signedIn($request)) {
            return redirect()->route('admin.push');
        }

        return view('admin.login', ['twoStep' => filled(config('webpush.admin.totp_secret'))]);
    }

    public function login(Request $request)
    {
        $cfg = config('webpush.admin');
        $minutes = (int) $cfg['lockout_minutes'];
        $ipKey = 'push-admin-login:'.sha1((string) $request->ip());
        $allKey = 'push-admin-login:all';

        // Locked: one address tried too often, or too many failures from everywhere together
        foreach ([[$ipKey, $cfg['max_attempts_per_ip']], [$allKey, $cfg['max_attempts_global']]] as [$key, $max]) {
            if (RateLimiter::tooManyAttempts($key, (int) $max)) {
                AdminLoginAttempt::record($request, false, 'locked');
                $wait = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

                return back()->withErrors(['password' => "Too many failed attempts. Sign-in is locked for {$wait} minute(s)."]);
            }
        }

        $fail = function (string $reason, string $message) use ($request, $ipKey, $allKey, $minutes) {
            RateLimiter::hit($ipKey, $minutes * 60);
            RateLimiter::hit($allKey, $minutes * 60);
            AdminLoginAttempt::record($request, false, $reason);
            usleep(random_int(300000, 700000)); // slows guessing, hides timing

            return back()->withErrors(['password' => $message]);
        };

        $request->validate(['password' => ['required', 'string', 'max:200'], 'code' => ['nullable', 'string', 'max:12']]);

        if (! Hash::check((string) $request->input('password'), (string) $cfg['password_hash'])) {
            return $fail('wrong_password', 'Incorrect password or code.');
        }

        $secret = (string) ($cfg['totp_secret'] ?? '');
        if ($secret !== '') {
            $step = Totp::verify($secret, (string) $request->input('code'));
            if ($step === null) {
                return $fail('wrong_code', 'Incorrect password or code.');
            }
            // Each code works once, even inside its 30 seconds
            if (! Cache::add('push-admin-totp-used:'.$step, true, now()->addMinutes(3))) {
                return $fail('code_reused', 'That code was already used. Wait for the next one.');
            }
        }

        RateLimiter::clear($ipKey);
        $request->session()->regenerate(); // new session id: blocks session fixation
        $request->session()->put([
            'push_admin_ok' => true,
            'push_admin_seen' => time(),
            'push_admin_since' => time(),
            'push_admin_fp' => PushAdmin::fingerprint(),
        ]);
        AdminLoginAttempt::record($request, true);

        return redirect()->route('admin.push');
    }

    public function logout(Request $request)
    {
        if (PushAdmin::signedIn($request)) {
            AdminLoginAttempt::record($request, true, 'logout');
        }
        $request->session()->forget(PushAdmin::SESSION_KEYS);
        $request->session()->invalidate();       // a fresh, empty session
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You are signed out.');
    }

    public const TTLS = [3600 => '1 hour', 21600 => '6 hours', 86400 => '1 day', 604800 => '1 week', 2419200 => '4 weeks'];

    public function index(Request $request)
    {
        $counts = [
            'all' => PushSubscription::count(),
            'mobile' => PushSubscription::where('platform', 'mobile')->count(),
            'desktop' => PushSubscription::where('platform', 'desktop')->count(),
            'installed' => PushSubscription::where('installed', true)->count(),
        ];

        // "Use again": prefill the form from an earlier notification
        $prefill = $request->filled('from') ? PushMessage::find($request->integer('from')) : null;

        $seen = Cache::get('push.scheduler_seen');

        return view('admin.push', [
            'counts' => $counts,
            'devices' => PushSubscription::orderByDesc('last_seen_at')->orderByDesc('id')->limit(300)->get(),
            'messages' => $this->messageQuery()->limit(30)->get(),
            'problem' => PushSender::problem(),
            'siteUrl' => url('/'),
            'prefill' => $prefill,
            'ttls' => self::TTLS,
            'schedulerSeen' => $seen ? Carbon::createFromTimestamp($seen) : null,
            'overdue' => PushMessage::where('status', 'scheduled')->where('scheduled_at', '<', now()->subMinutes(2))->count(),
            'security' => [
                'two_step' => filled(config('webpush.admin.totp_secret')),
                'ip_limited' => ! empty(config('webpush.admin.allowed_ips')),
                'custom_path' => config('webpush.admin.path') !== 'admin',
                'https' => $request->isSecure(),
                'session_ends' => now()->setTimestamp((int) $request->session()->get('push_admin_since', time()) + 3600 * max(1, (int) config('webpush.admin.session_hours', 8))),
                'failed_24h' => AdminLoginAttempt::where('success', false)->where('created_at', '>=', now()->subDay())->count(),
                'recent' => AdminLoginAttempt::latest('id')->limit(10)->get(),
            ],
        ]);
    }

    /** Live numbers for the open admin page (polled every few seconds). */
    public function stats()
    {
        return response()->json([
            'messages' => $this->messageQuery()->limit(30)->get()->map(fn ($m) => [
                'id' => $m->id,
                'status' => $m->status,
                'sent' => $m->sent,
                'failed' => $m->failed,
                'delivered' => $m->delivered_count,
                'clicked' => $m->clicked_count,
            ]),
            'devices' => PushSubscription::get(['id', 'last_delivered_at'])->map(fn ($d) => [
                'id' => $d->id,
                'last_delivered_at' => $d->last_delivered_at?->toIso8601String(),
            ]),
        ]);
    }

    public function send(Request $request, PushSender $sender)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:240'],
            'url' => ['nullable', 'string', 'max:500', 'regex:#^/(?!/)#'],
            'target' => ['required', 'string', Rule::in(['all', 'mobile', 'desktop', 'installed', 'device'])],
            'device_id' => ['nullable', 'required_if:target,device', 'integer', 'exists:push_subscriptions,id'],

            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'image_url' => ['nullable', 'string', 'max:500', 'regex:#^(https://\S+|/uploads/push/[A-Za-z0-9-]+\.(?:jpe?g|png|webp|gif))$#'],
            'rich_body' => ['nullable', 'string', 'max:5000'],

            'action_title' => ['nullable', 'array', 'max:2'],
            'action_title.*' => ['nullable', 'string', 'max:30'],
            'action_url' => ['nullable', 'array', 'max:2'],
            'action_url.*' => ['nullable', 'string', 'max:500', 'regex:#^(/(?!/)\S*|https://\S+)$#'],

            'require_interaction' => ['nullable', 'boolean'],
            'silent' => ['nullable', 'boolean'],
            'urgency' => ['nullable', Rule::in(PushMessage::URGENCIES)],
            'ttl' => ['nullable', 'integer', Rule::in(array_keys(self::TTLS))],
            'tag' => ['nullable', 'string', 'max:40', 'alpha_dash'],

            'when' => ['nullable', Rule::in(['now', 'later'])],
            'scheduled_local' => ['nullable', 'required_if:when,later', 'date_format:Y-m-d\TH:i'],
            'tz' => ['nullable', 'timezone:all_with_bc'], // browsers may report old names such as Asia/Calcutta
        ], [
            'url.regex' => 'Use a page on this site, starting with / (for example /dashboard).',
            'image_url.regex' => 'Use an https:// image address, or upload a file.',
            'action_url.*.regex' => 'Button links must start with / (a page on this site) or https://.',
            'scheduled_local.required_if' => 'Pick the date and time to send it.',
        ]);

        $target = $data['target'] === 'device' ? 'device:'.$data['device_id'] : $data['target'];

        // Buttons: a title needs a link and the other way round
        $actions = [];
        foreach ([0, 1] as $i) {
            $t = trim((string) ($data['action_title'][$i] ?? ''));
            $u = trim((string) ($data['action_url'][$i] ?? ''));
            if ($t === '' && $u === '') {
                continue;
            }
            if ($t === '' || $u === '') {
                throw ValidationException::withMessages(["action_title.$i" => 'Give button '.($i + 1).' both a label and a link, or leave both empty.']);
            }
            $actions[] = ['title' => $t, 'url' => $u];
        }

        $scheduledAt = null;
        if (($data['when'] ?? 'now') === 'later') {
            $tz = $data['tz'] ?? config('app.timezone');
            $scheduledAt = Carbon::createFromFormat('Y-m-d\TH:i', $data['scheduled_local'], $tz)->utc();
            if ($scheduledAt->lt(now()->addSeconds(30))) {
                throw ValidationException::withMessages(['scheduled_local' => 'Pick a time at least a minute from now.']);
            }
            if ($scheduledAt->gt(now()->addDays(60))) {
                throw ValidationException::withMessages(['scheduled_local' => 'Scheduling is limited to 60 days ahead.']);
            }
        } elseif (PushSubscription::forTarget($target)->doesntExist()) {
            return back()->withInput()->withErrors(['send' => 'No devices match that target yet.']);
        }

        $image = $data['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $name = Str::uuid().'.'.strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
            $file->move(public_path('uploads/push'), $name);
            $image = '/uploads/push/'.$name;
        }

        $message = PushMessage::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'url' => ($data['url'] ?? '') ?: '/',
            'target' => $target,
            'image' => $image,
            'rich_body' => filled($data['rich_body'] ?? null) ? $data['rich_body'] : null,
            'actions' => $actions ?: null,
            'options' => array_filter([
                'require_interaction' => (bool) ($data['require_interaction'] ?? false),
                'silent' => (bool) ($data['silent'] ?? false),
                'urgency' => $data['urgency'] ?? 'normal',
                'ttl' => (int) ($data['ttl'] ?? config('webpush.ttl')),
                'tag' => $data['tag'] ?? null,
            ], fn ($v) => $v !== null && $v !== false),
            'status' => $scheduledAt ? 'scheduled' : 'sending',
            'scheduled_at' => $scheduledAt,
        ]);

        // Chrome drops payloads over ~4 KB
        if (strlen($message->payload()) > 3500) {
            $message->delete();

            return back()->withInput()->withErrors(['send' => 'This notification is too large. Shorten the text or button labels.']);
        }

        if ($scheduledAt) {
            return redirect()->route('admin.push')->with('status', 'Scheduled for '.$scheduledAt->copy()->setTimezone($data['tz'] ?? config('app.timezone'))->format('d M Y, H:i').' ('.$message->targetLabel().').');
        }

        return $this->deliver($sender, $message);
    }

    public function test(PushSubscription $device, PushSender $sender)
    {
        $message = PushMessage::create([
            'title' => 'Home Network Firewall test notification',
            'body' => 'Notifications are working on this device.',
            'url' => '/',
            'target' => 'device:'.$device->id,
            'options' => ['tag' => 'test'],
            'status' => 'sending',
        ]);

        return $this->deliver($sender, $message);
    }

    /** Send a scheduled notification right away. */
    public function sendNow(PushMessage $message, PushSender $sender)
    {
        $claimed = PushMessage::whereKey($message->id)->where('status', 'scheduled')->update(['status' => 'sending']);
        if (! $claimed) {
            return back()->withErrors(['send' => 'That notification is no longer scheduled.']);
        }

        return $this->deliver($sender, $message->fresh());
    }

    public function cancel(PushMessage $message)
    {
        $cancelled = PushMessage::whereKey($message->id)->where('status', 'scheduled')->update(['status' => 'cancelled']);

        return $cancelled
            ? back()->with('status', 'Scheduled notification cancelled.')
            : back()->withErrors(['send' => 'That notification is no longer scheduled.']);
    }

    public function destroy(PushSubscription $device)
    {
        $device->delete();

        return back()->with('status', 'Device removed. It will stop receiving notifications until it allows them again.');
    }

    private function messageQuery()
    {
        return PushMessage::query()
            ->withCount([
                'deliveries as delivered_count' => fn ($q) => $q->whereNotNull('delivered_at'),
                'deliveries as clicked_count' => fn ($q) => $q->whereNotNull('clicked_at'),
            ])
            ->orderByRaw("CASE WHEN status = 'scheduled' THEN 0 ELSE 1 END")
            ->orderByRaw('COALESCE(sent_at, scheduled_at, created_at) DESC')
            ->orderByDesc('id');
    }

    private function deliver(PushSender $sender, PushMessage $message)
    {
        try {
            $r = $sender->sendMessage($message);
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

        return redirect()->route('admin.push')->with('status', $msg.' Delivery to each device shows below as it is confirmed.');
    }
}
