<?php

namespace Tests\Feature;

use App\Http\Middleware\PushAdmin;
use App\Models\AdminLoginAttempt;
use App\Support\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->secret = Totp::newSecret();
        config([
            'webpush.public_key' => 'k', 'webpush.private_key' => 'k',
            'webpush.admin.password_hash' => Hash::make('correct horse battery'),
            'webpush.admin.totp_secret' => null,
        ]);
    }

    private function signedIn(array $extra = []): static
    {
        return $this->withSession(array_merge([
            'push_admin_ok' => true, 'push_admin_seen' => time(), 'push_admin_since' => time(),
            'push_admin_fp' => PushAdmin::fingerprint(),
        ], $extra));
    }

    public function test_totp_matches_rfc_6238_vectors(): void
    {
        $s = Totp::base32Encode('12345678901234567890');
        $this->assertSame('94287082', Totp::code($s, intdiv(59, 30), 8));
        $this->assertSame('07081804', Totp::code($s, intdiv(1111111109, 30), 8));
        $this->assertSame('69279037', Totp::code($s, intdiv(2000000000, 30), 8));
        $this->assertNotNull(Totp::verify($s, '287082', 59));
        $this->assertNull(Totp::verify($s, '287082', 59 + 90), 'Outside the drift window');
        $this->assertSame('12345678901234567890', Totp::base32Decode($s));
    }

    public function test_login_logs_success_and_failure(): void
    {
        $this->post('/admin/login', ['password' => 'nope'])->assertSessionHasErrors('password');
        $this->post('/admin/login', ['password' => 'correct horse battery'])->assertRedirect('/admin/push');

        $this->assertSame(['wrong_password', null], AdminLoginAttempt::orderBy('id')->pluck('reason')->all());
        $this->assertSame([false, true], AdminLoginAttempt::orderBy('id')->pluck('success')->all());
    }

    public function test_two_step_code_is_required_and_single_use(): void
    {
        config(['webpush.admin.totp_secret' => $this->secret]);
        $this->get('/admin/login')->assertOk()->assertSee('authenticator app');

        // Right password, no code / wrong code
        $this->post('/admin/login', ['password' => 'correct horse battery'])->assertSessionHasErrors('password');
        $this->post('/admin/login', ['password' => 'correct horse battery', 'code' => '000000'])->assertSessionHasErrors('password');
        $this->get('/admin/push')->assertRedirect('/admin/login');

        $code = Totp::code($this->secret, Totp::timestep());
        $this->post('/admin/login', ['password' => 'correct horse battery', 'code' => $code])->assertRedirect('/admin/push');
        $this->get('/admin/push')->assertOk();

        // The same code cannot be used again
        $this->post('/admin/logout');
        $this->post('/admin/login', ['password' => 'correct horse battery', 'code' => $code])
            ->assertSessionHasErrors(['password' => 'That code was already used. Wait for the next one.']);
        $this->assertSame('code_reused', AdminLoginAttempt::latest('id')->value('reason'));
    }

    public function test_wrong_attempts_lock_sign_in(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['password' => 'guess'.$i]);
        }
        // Even the right password is refused while locked
        $this->post('/admin/login', ['password' => 'correct horse battery'])
            ->assertSessionHasErrors('password');
        $this->assertStringContainsString('locked', session('errors')->first('password'));
        $this->assertSame('locked', AdminLoginAttempt::latest('id')->value('reason'));
        $this->get('/admin/push')->assertRedirect('/admin/login');
    }

    public function test_sessions_end_on_idle_on_age_and_on_password_change(): void
    {
        $this->signedIn()->get('/admin/push')->assertOk();
        $this->signedIn(['push_admin_seen' => time() - 3600])->get('/admin/push')->assertRedirect('/admin/login');
        $this->signedIn(['push_admin_since' => time() - 9 * 3600])->get('/admin/push')->assertRedirect('/admin/login');

        $old = PushAdmin::fingerprint();
        config(['webpush.admin.password_hash' => Hash::make('a new password!!')]);
        $this->withSession(['push_admin_ok' => true, 'push_admin_seen' => time(), 'push_admin_since' => time(), 'push_admin_fp' => $old])
            ->get('/admin/push')->assertRedirect('/admin/login');
    }

    public function test_polling_does_not_keep_an_idle_session_alive(): void
    {
        $seen = time() - 600;
        $this->signedIn(['push_admin_seen' => $seen])->getJson('/admin/push/stats')->assertOk();
        $this->assertSame($seen, session('push_admin_seen'));
    }

    public function test_logout_ends_the_session(): void
    {
        $this->signedIn()->post('/admin/logout')->assertRedirect('/admin/login');
        $this->get('/admin/push')->assertRedirect('/admin/login');
        $this->assertSame('logout', AdminLoginAttempt::latest('id')->value('reason'));
    }

    public function test_ip_allowlist_hides_the_admin(): void
    {
        config(['webpush.admin.allowed_ips' => ['203.0.113.0/24']]);
        $this->get('/admin/login')->assertNotFound();
        $this->signedIn()->get('/admin/push')->assertNotFound();

        $this->flushSession();
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])->get('/admin/login')->assertOk();
    }

    public function test_security_headers_on_admin_pages(): void
    {
        $res = $this->get('/admin/login')->assertOk();
        $res->assertHeader('X-Frame-Options', 'DENY');
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString("frame-ancestors 'none'", $res->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('no-store', $res->headers->get('Cache-Control'));

        $this->signedIn()->get('/admin/push')->assertOk()->assertHeader('X-Frame-Options', 'DENY')->assertSee('Recent sign-ins');
    }
}
