<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Generates the VAPID key pair Chrome needs for web push. Pure PHP (OpenSSL), no package needed.
 */
class PushVapidKeys extends Command
{
    protected $signature = 'push:vapid';

    protected $description = 'Generate a VAPID key pair for Chrome push notifications';

    public function handle(): int
    {
        $key = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name' => 'prime256v1',
        ]);

        if ($key === false) {
            $this->error('OpenSSL could not create a P-256 key: '.openssl_error_string());

            return self::FAILURE;
        }

        $ec = openssl_pkey_get_details($key)['ec'];
        $pad = fn (string $b) => str_pad($b, 32, "\0", STR_PAD_LEFT);
        $b64 = fn (string $b) => rtrim(strtr(base64_encode($b), '+/', '-_'), '=');

        $public = $b64("\x04".$pad($ec['x']).$pad($ec['y']));
        $private = $b64($pad($ec['d']));

        $this->line('Add these to .env (keep the private key secret; changing keys later invalidates every subscription):');
        $this->newLine();
        $this->line("VAPID_PUBLIC_KEY={$public}");
        $this->line("VAPID_PRIVATE_KEY={$private}");
        $this->line('VAPID_SUBJECT=mailto:admin@wwwebtech.in');

        return self::SUCCESS;
    }
}
