<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Creates the password hash for the push admin panel (/admin/push).
 *
 *   php artisan push:admin-password            asks for a password
 *   php artisan push:admin-password --random   makes a random one and shows it once
 */
class PushAdminPassword extends Command
{
    protected $signature = 'push:admin-password {--random : Generate a random password}';

    protected $description = 'Create the ADMIN_PASSWORD_HASH line for the push admin panel';

    public function handle(): int
    {
        if ($this->option('random')) {
            $password = Str::password(16, symbols: false);
            $this->line("Admin password: {$password}");
        } else {
            $password = (string) $this->secret('New admin password (at least 10 characters)');
            if (strlen($password) < 10) {
                $this->error('Use at least 10 characters.');

                return self::FAILURE;
            }
        }

        $this->newLine();
        $this->line('Add this line to .env (single quotes keep the $ signs intact):');
        $this->line("ADMIN_PASSWORD_HASH='".Hash::make($password)."'");

        return self::SUCCESS;
    }
}
