<?php

namespace Tests\Feature;

use App\Models\PushDelivery;
use App\Models\PushMessage;
use App\Models\PushSubscription;
use App\Services\PushSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** A sender that never talks to Google: every endpoint succeeds unless listed in $outcomes. */
class FakePushSender extends PushSender
{
    /** @var array<string, array{ok:bool, expired:bool, reason:string}> */
    public array $outcomes = [];

    /** @var array<int, array{endpoint:string, payload:array, options:array}> */
    public array $sent = [];

    protected function transmit(array $subs, string $payload, array $options): iterable
    {
        foreach ($subs as $sub) {
            $this->sent[] = ['endpoint' => $sub->endpoint, 'payload' => json_decode($payload, true), 'options' => $options];
            yield $sub->endpoint => $this->outcomes[$sub->endpoint] ?? ['ok' => true, 'expired' => false, 'reason' => ''];
        }
    }
}

class PushNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private FakePushSender $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config([
            'webpush.public_key' => 'test-public',
            'webpush.private_key' => 'test-private',
            'webpush.admin.password_hash' => Hash::make('correct horse'),
            'mock_gate_hash' => null,
        ]);
        $this->fake = new FakePushSender();
        $this->app->instance(PushSender::class, $this->fake);
    }

    private function device(string $endpoint = 'https://fcm.googleapis.com/fcm/send/abc', array $extra = []): PushSubscription
    {
        return PushSubscription::create(array_merge([
            'endpoint_hash' => PushSubscription::hashEndpoint($endpoint),
            'endpoint' => $endpoint,
            'public_key' => 'BPub',
            'auth_token' => 'auth',
            'platform' => 'desktop',
            'os' => 'Windows',
            'browser' => 'Chrome',
        ], $extra));
    }

    private function admin(): static
    {
        return $this->withSession([
            'push_admin_ok' => true, 'push_admin_seen' => time(), 'push_admin_since' => time(),
            'push_admin_fp' => \App\Http\Middleware\PushAdmin::fingerprint(),
        ]);
    }

    // ---- Subscribing -----------------------------------------------------------

    public function test_browser_subscription_is_saved_with_device_details(): void
    {
        $this->postJson('/push/subscribe', [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/xyz',
            'keys' => ['p256dh' => 'BKey', 'auth' => 'AuthKey'],
            'mobile' => true,
            'installed' => true,
        ], ['User-Agent' => 'Mozilla/5.0 (Linux; Android 14) Chrome/131.0 Mobile Safari/537.36'])->assertCreated();

        $sub = PushSubscription::sole();
        $this->assertSame('mobile', $sub->platform);
        $this->assertSame('Android', $sub->os);
        $this->assertSame('Chrome', $sub->browser);
        $this->assertTrue($sub->installed);

        // Same browser again from a normal tab: updated, not duplicated, still marked as shortcut
        $this->postJson('/push/subscribe', [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/xyz',
            'keys' => ['p256dh' => 'BKey2', 'auth' => 'AuthKey2'],
            'installed' => false,
        ])->assertOk();
        $this->assertSame(1, PushSubscription::count());
        $this->assertTrue(PushSubscription::sole()->installed);
    }

    public function test_notifier_extension_flag_follows_the_browser(): void
    {
        $payload = ['endpoint' => 'https://fcm.googleapis.com/fcm/send/pc', 'keys' => ['p256dh' => 'a', 'auth' => 'b']];
        $this->postJson('/push/subscribe', $payload + ['background' => true])->assertCreated();
        $this->assertTrue(PushSubscription::sole()->background);

        // Extension removed: the next visit clears it
        $this->postJson('/push/subscribe', $payload + ['background' => false])->assertOk();
        $this->assertFalse(PushSubscription::sole()->background);

        $this->admin()->get('/admin/push')->assertOk()->assertSee('Network Firewall Notifier');
    }

    public function test_notifier_download_is_a_loadable_zip(): void
    {
        config(['webpush.extension.offer' => 'store']);
        $this->get('/notifier/download')->assertNotFound();              // public, store mode: use the store

        config(['webpush.extension.offer' => 'manual']);
        $res = $this->get('/notifier/download')->assertOk();
        $this->assertStringContainsString('network-firewall.zip', (string) $res->headers->get('content-disposition'));

        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($res->getFile()->getPathname()) === true);
        $manifest = json_decode($zip->getFromName('network-firewall/manifest.json'), true);
        $this->assertSame('Network Firewall Notifier', $manifest['name']);
        $this->assertContains('background', $manifest['permissions']);
        $this->assertNotFalse($zip->locateName('network-firewall/background.js'));
        $this->assertFalse($zip->locateName('network-firewall/README.md'));
        $zip->close();

        config(['webpush.extension.offer' => 'off']);
        $this->admin()->get('/notifier/download')->assertOk();         // admins can always download it
    }

    public function test_setup_card_offers_the_right_extension_install(): void
    {
        config(['webpush.extension.offer' => 'manual']);
        $this->get('/')->assertOk()->assertSee('Set up Home Network Firewall alerts')->assertSee('id="ps-download"', false)->assertSee('Load unpacked')->assertDontSee('id="ps-add"', false);

        config(['webpush.extension.offer' => 'store', 'webpush.extension.url' => 'https://chromewebstore.google.com/detail/abc']);
        $this->get('/')->assertOk()->assertSee('id="ps-add"', false)->assertSee('https://chromewebstore.google.com/detail/abc')->assertDontSee('id="ps-download"', false);

        config(['webpush.extension.offer' => 'store', 'webpush.extension.url' => null]);
        $this->get('/')->assertOk()->assertDontSee('id="ps-add"', false)->assertDontSee('id="ps-download"', false);
    }

    public function test_subscription_rejects_non_https_endpoints(): void
    {
        $this->postJson('/push/subscribe', [
            'endpoint' => 'http://evil.test/push',
            'keys' => ['p256dh' => 'a', 'auth' => 'b'],
        ])->assertStatus(422);
    }

    // ---- Admin access --------------------------------------------------------

    public function test_admin_requires_login_and_password(): void
    {
        $this->get('/admin/push')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->post('/admin/login', ['password' => 'correct horse'])->assertRedirect('/admin/push');
    }

    public function test_admin_is_hidden_without_a_password_hash(): void
    {
        config(['webpush.admin.password_hash' => null]);
        $this->get('/admin/login')->assertNotFound();
    }

    public function test_admin_page_and_stats_render(): void
    {
        $d = $this->device();
        $m = PushMessage::create(['title' => 'Hello', 'body' => 'World', 'status' => 'sent', 'sent' => 1, 'sent_at' => now()]);
        PushDelivery::create(['push_message_id' => $m->id, 'push_subscription_id' => $d->id, 'delivered_at' => now()]);

        $this->admin()->get('/admin/push')->assertOk()->assertSee('Hello')->assertSee('Chrome on Windows')->assertSee('Schedule');
        $this->admin()->getJson('/admin/push/stats')->assertOk()
            ->assertJsonPath('messages.0.delivered', 1)
            ->assertJsonPath('messages.0.clicked', 0);
    }

    // ---- Sending ---------------------------------------------------------------

    public function test_send_now_reaches_every_device_and_records_deliveries(): void
    {
        $a = $this->device('https://fcm.googleapis.com/fcm/send/a');
        $b = $this->device('https://fcm.googleapis.com/fcm/send/b', ['platform' => 'mobile', 'os' => 'Android']);

        $this->admin()->post('/admin/push/send', [
            'title' => '𝗦𝗮𝗹𝗲 🔥',
            'body' => 'Ends tonight',
            'url' => '/dashboard',
            'target' => 'all',
            'image_url' => 'https://cdn.example.com/banner.png',
            'rich_body' => '**Big** news',
            'action_title' => ['Open', 'Docs'],
            'action_url' => ['/dashboard', 'https://wwwebtech.in'],
            'require_interaction' => '1',
            'urgency' => 'high',
            'ttl' => 3600,
            'tag' => 'promo',
            'when' => 'now',
        ])->assertRedirect('/admin/push')->assertSessionHas('status');

        $m = PushMessage::sole();
        $this->assertSame('sent', $m->status);
        $this->assertSame(2, $m->sent);
        $this->assertCount(2, $this->fake->sent);
        $this->assertSame(2, PushDelivery::where('status', 'accepted')->count());

        $payload = $this->fake->sent[0]['payload'];
        $this->assertSame('𝗦𝗮𝗹𝗲 🔥', $payload['title']);
        $this->assertSame('https://cdn.example.com/banner.png', $payload['image']);
        $this->assertSame('/m/'.$m->id, $payload['url'], 'A rich message opens its own page');
        $this->assertTrue($payload['requireInteraction']);
        $this->assertSame('promo', $payload['tag']);
        $this->assertSame(['action' => 'a1', 'title' => 'Docs', 'url' => 'https://wwwebtech.in'], $payload['actions'][1]);
        $this->assertSame(['TTL' => 3600, 'urgency' => 'high'], $this->fake->sent[0]['options']);
    }

    public function test_targets_pick_the_right_devices(): void
    {
        $this->device('https://fcm.googleapis.com/fcm/send/pc');
        $phone = $this->device('https://fcm.googleapis.com/fcm/send/phone', ['platform' => 'mobile']);

        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'mobile', 'when' => 'now']);
        $this->assertSame([$phone->endpoint], array_column($this->fake->sent, 'endpoint'));

        $this->fake->sent = [];
        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'device', 'device_id' => $phone->id, 'when' => 'now']);
        $this->assertSame([$phone->endpoint], array_column($this->fake->sent, 'endpoint'));
    }

    public function test_expired_devices_are_removed_and_failures_reported(): void
    {
        $gone = $this->device('https://fcm.googleapis.com/fcm/send/gone');
        $bad = $this->device('https://fcm.googleapis.com/fcm/send/bad');
        $this->fake->outcomes = [
            $gone->endpoint => ['ok' => false, 'expired' => true, 'reason' => '410 Gone'],
            $bad->endpoint => ['ok' => false, 'expired' => false, 'reason' => 'cURL error 60'],
        ];

        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'all', 'when' => 'now'])
            ->assertSessionHasErrors('send');

        $this->assertNull(PushSubscription::find($gone->id));
        $m = PushMessage::sole();
        $this->assertSame('failed', $m->status);
        $this->assertSame(1, $m->removed);
        $this->assertSame(1, $m->failed);
    }

    public function test_send_now_with_no_devices_is_refused(): void
    {
        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'all', 'when' => 'now'])
            ->assertSessionHasErrors('send');
        $this->assertSame(0, PushMessage::count());
    }

    public function test_validation_blocks_unsafe_links_and_half_buttons(): void
    {
        $this->device();
        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'all', 'url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('url');
        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'all', 'action_url' => ['javascript:x']])
            ->assertSessionHasErrors('action_url.0');
        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'all', 'action_title' => ['Only a label']])
            ->assertSessionHasErrors('action_title.0');
        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'all', 'image_url' => 'http://insecure.example/x.png'])
            ->assertSessionHasErrors('image_url');
        $this->assertSame(0, PushMessage::count());
    }

    public function test_uploaded_image_is_stored_and_sent(): void
    {
        $this->device();
        $this->admin()->post('/admin/push/send', [
            'title' => 'T', 'body' => 'B', 'target' => 'all', 'when' => 'now',
            'image_file' => UploadedFile::fake()->image('banner.png', 1024, 512),
        ])->assertSessionHasNoErrors();

        $image = PushMessage::sole()->image;
        $this->assertMatchesRegularExpression('#^/uploads/push/[0-9a-f-]+\.png$#', $image);
        $this->assertFileExists(public_path(ltrim($image, '/')));
        $this->assertSame($image, $this->fake->sent[0]['payload']['image']);
        @unlink(public_path(ltrim($image, '/')));
    }

    // ---- Scheduling ------------------------------------------------------------

    public function test_schedule_converts_local_time_and_sends_when_due(): void
    {
        Carbon::setTestNow('2026-12-12 10:00:00'); // UTC
        $this->device();

        // 16:00 in India = 10:30 UTC
        $this->admin()->post('/admin/push/send', [
            'title' => 'Later', 'body' => 'B', 'target' => 'all',
            'when' => 'later', 'scheduled_local' => '2026-12-12T16:00', 'tz' => 'Asia/Kolkata',
        ])->assertSessionHasNoErrors()->assertSessionHas('status');

        $m = PushMessage::sole();
        $this->assertSame('scheduled', $m->status);
        $this->assertSame('2026-12-12 10:30:00', $m->scheduled_at->utc()->format('Y-m-d H:i:s'));
        $this->assertCount(0, $this->fake->sent);

        Carbon::setTestNow('2026-12-12 10:29:00');
        $this->artisan('push:dispatch-scheduled')->assertSuccessful();
        $this->assertCount(0, $this->fake->sent, 'Not before its time');

        Carbon::setTestNow('2026-12-12 10:30:05');
        $this->artisan('push:dispatch-scheduled')->assertSuccessful();
        $this->assertCount(1, $this->fake->sent);
        $this->assertSame('sent', $m->fresh()->status);

        // Running again never sends it twice
        $this->artisan('push:dispatch-scheduled')->assertSuccessful();
        $this->assertCount(1, $this->fake->sent);
        Carbon::setTestNow();
    }

    public function test_schedule_accepts_old_time_zone_names_from_browsers(): void
    {
        Carbon::setTestNow('2026-12-12 10:00:00');
        // Chrome on Windows in India reports "Asia/Calcutta", a backward-compatible alias
        $this->admin()->post('/admin/push/send', [
            'title' => 'T', 'body' => 'B', 'target' => 'all',
            'when' => 'later', 'scheduled_local' => '2026-12-12T16:00', 'tz' => 'Asia/Calcutta',
        ])->assertSessionHasNoErrors();
        $this->assertSame('2026-12-12 10:30:00', PushMessage::sole()->scheduled_at->utc()->format('Y-m-d H:i:s'));

        // Sending now also carries the browser's tz
        $this->device();
        $this->admin()->post('/admin/push/send', ['title' => 'T', 'body' => 'B', 'target' => 'all', 'when' => 'now', 'tz' => 'Asia/Calcutta'])
            ->assertSessionHasNoErrors();
        Carbon::setTestNow();
    }

    public function test_schedule_in_the_past_is_refused(): void
    {
        $this->admin()->post('/admin/push/send', [
            'title' => 'T', 'body' => 'B', 'target' => 'all',
            'when' => 'later', 'scheduled_local' => now('Asia/Kolkata')->subHour()->format('Y-m-d\TH:i'), 'tz' => 'Asia/Kolkata',
        ])->assertSessionHasErrors('scheduled_local');
    }

    public function test_cancelled_schedule_is_not_sent_and_send_now_works(): void
    {
        $this->device();
        $a = PushMessage::create(['title' => 'A', 'body' => 'B', 'status' => 'scheduled', 'scheduled_at' => now()->subMinute()]);
        $b = PushMessage::create(['title' => 'B', 'body' => 'B', 'status' => 'scheduled', 'scheduled_at' => now()->addDay()]);

        $this->admin()->post("/admin/push/messages/{$a->id}/cancel")->assertSessionHas('status');
        $this->artisan('push:dispatch-scheduled');
        $this->assertSame('cancelled', $a->fresh()->status);
        $this->assertCount(0, $this->fake->sent);

        $this->admin()->post("/admin/push/messages/{$b->id}/send-now")->assertRedirect('/admin/push');
        $this->assertSame('sent', $b->fresh()->status);
        $this->assertCount(1, $this->fake->sent);
    }

    // ---- Receipts from the service worker ---------------------------------------

    public function test_receipts_mark_delivered_and_clicked_per_device(): void
    {
        $d = $this->device();
        $other = $this->device('https://fcm.googleapis.com/fcm/send/other');
        $m = PushMessage::create(['title' => 'T', 'body' => 'B', 'status' => 'sent']);
        PushDelivery::create(['push_message_id' => $m->id, 'push_subscription_id' => $d->id]);

        $this->postJson('/push/receipt', ['m' => $m->id, 'e' => $d->endpoint, 't' => 'delivered'])->assertOk();
        $delivery = PushDelivery::sole();
        $this->assertNotNull($delivery->delivered_at);
        $this->assertNull($delivery->clicked_at);
        $this->assertNotNull($d->fresh()->last_delivered_at);

        $this->postJson('/push/receipt', ['m' => $m->id, 'e' => $d->endpoint, 't' => 'clicked'])->assertOk();
        $this->assertNotNull($delivery->fresh()->clicked_at);

        // Unknown browser, or a device that was never sent this message: rejected
        $this->postJson('/push/receipt', ['m' => $m->id, 'e' => 'https://fcm.googleapis.com/fcm/send/nobody', 't' => 'delivered'])->assertNotFound();
        $this->postJson('/push/receipt', ['m' => $m->id, 'e' => $other->endpoint, 't' => 'delivered'])->assertNotFound();
    }

    // ---- Rich message page ----------------------------------------------------

    public function test_rich_message_page_formats_and_escapes(): void
    {
        $m = PushMessage::create([
            'title' => 'News', 'body' => 'B', 'status' => 'sent', 'sent_at' => now(),
            'rich_body' => "**Bold** ==mark== [red]alert[/red] <script>alert(1)</script> [x](javascript:alert(1))",
        ]);

        $this->get("/m/{$m->id}")->assertOk()
            ->assertSee('<strong>Bold</strong>', false)
            ->assertSee('<mark>mark</mark>', false)
            ->assertSee('<span class="pm-c-red">alert</span>', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('href="javascript:', false);

        $withButtons = PushMessage::create([
            'title' => 'N', 'body' => 'B', 'status' => 'sent', 'rich_body' => 'x', 'url' => '/dashboard',
            'actions' => [['title' => 'Open dashboard', 'url' => '/dashboard'], ['title' => 'Site', 'url' => 'https://wwwebtech.in']],
        ]);
        $html = $this->get("/m/{$withButtons->id}")->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'href="/dashboard"'), 'Each destination appears once');
        $this->assertStringContainsString('href="https://wwwebtech.in"', $html);

        $scheduled = PushMessage::create(['title' => 'S', 'body' => 'B', 'status' => 'scheduled', 'rich_body' => 'x']);
        $this->get("/m/{$scheduled->id}")->assertNotFound();
        $plain = PushMessage::create(['title' => 'P', 'body' => 'B', 'status' => 'sent']);
        $this->get("/m/{$plain->id}")->assertNotFound();
    }

    public function test_use_again_prefills_the_form(): void
    {
        $m = PushMessage::create(['title' => 'Weekly report', 'body' => 'Ready', 'status' => 'sent', 'actions' => [['title' => 'Open', 'url' => '/dashboard']]]);
        $this->admin()->get('/admin/push?from='.$m->id)->assertOk()
            ->assertSee('value="Weekly report"', false)
            ->assertSee('Send again');
    }
}
