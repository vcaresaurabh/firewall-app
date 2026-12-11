<?php

namespace App\Console\Commands;

use App\Support\Totp;
use Illuminate\Console\Command;

/**
 * Two-step login for the push admin panel.
 *
 *   php artisan push:admin-2fa                 new secret: add it to an authenticator app, then to .env
 *   php artisan push:admin-2fa --verify=123456 check a code against ADMIN_TOTP_SECRET in .env
 *
 * Turning it off: empty ADMIN_TOTP_SECRET in .env. Changing it signs out every admin session.
 */
class PushAdmin2fa extends Command
{
    protected $signature = 'push:admin-2fa {--verify= : Check a 6-digit code against the configured secret}';

    protected $description = 'Set up the two-step login code for the push admin panel';

    public function handle(): int
    {
        if ($code = $this->option('verify')) {
            $secret = (string) config('webpush.admin.totp_secret');
            if ($secret === '') {
                $this->error('ADMIN_TOTP_SECRET is not set in .env.');

                return self::FAILURE;
            }
            if (Totp::verify($secret, (string) $code) === null) {
                $this->error('That code does not match. Check the phone\'s clock, or that you added the right key.');

                return self::FAILURE;
            }
            $this->info('Code is correct: two-step login works.');

            return self::SUCCESS;
        }

        $secret = Totp::newSecret();
        $label = parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'admin';

        $this->line('1) In Google Authenticator (or Microsoft Authenticator, Authy): + → "Enter a setup key"');
        $this->line('   Account: Home Network Firewall admin   Key: '.trim(chunk_split($secret, 4, ' ')).'   Type: Time based');
        $this->newLine();
        $this->line('   Or open this address on the phone:');
        $this->line('   '.Totp::uri($secret, $label, 'Home Network Firewall Admin'));
        $this->newLine();
        $this->line('2) Add this line to .env (this signs out current admin sessions):');
        $this->line('ADMIN_TOTP_SECRET='.$secret);
        $this->newLine();
        $this->line('3) Check it: php artisan config:clear && php artisan push:admin-2fa --verify=<code from the app>');

        return self::SUCCESS;
    }
}
