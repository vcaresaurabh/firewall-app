<?php
/*
 * One-time (and repeat-safe) setup for running the app on your own computer.
 * Called by start-windows.bat; also works on Mac/Linux:  php scripts/local-setup.php 8000
 *
 * - checks the PHP version and extensions
 * - creates .env, the app key, push (VAPID) keys and an admin password if they are missing
 * - points APP_URL at http://localhost:<port> and clears Codespaces-only settings
 * - creates and migrates the SQLite database
 * Never overwrites keys or a password that already exist.
 */

chdir(dirname(__DIR__));
$port = (int) ($argv[1] ?? 8000) ?: 8000;
$php = escapeshellarg(PHP_BINARY);

function fail(string $msg): never
{
    fwrite(STDERR, "\n[X] {$msg}\n");
    exit(1);
}

function ok(string $msg): void
{
    echo "[ok] {$msg}\n";
}

// ---- PHP itself --------------------------------------------------------------
if (PHP_VERSION_ID < 80200) {
    fail('PHP '.PHP_VERSION.' is too old. Install PHP 8.2 or newer (Laravel Herd installs 8.3+).');
}
$missing = array_filter(
    ['openssl', 'mbstring', 'pdo_sqlite', 'sqlite3', 'curl', 'fileinfo', 'tokenizer', 'ctype'],
    fn ($ext) => ! extension_loaded($ext)
);
if ($missing) {
    fail('PHP is missing these extensions: '.implode(', ', $missing).".\n    Turn them on in php.ini (remove the ; before extension=...), or use Laravel Herd, which has them on.\n    php.ini in use: ".(php_ini_loaded_file() ?: '(none)'));
}
ok('PHP '.PHP_VERSION);
if (! extension_loaded('gmp') && ! extension_loaded('bcmath')) {
    echo "[!] Neither gmp nor bcmath is on: push still works, just slower.\n";
}

// ---- .env helpers --------------------------------------------------------------
if (! file_exists('.env')) {
    copy('.env.example', '.env') or fail('Could not create .env from .env.example.');
    ok('Created .env');
}

function env_get(string $key): string
{
    foreach (file('.env', FILE_IGNORE_NEW_LINES) as $line) {
        if (str_starts_with($line, $key.'=')) {
            return trim(substr($line, strlen($key) + 1), " \"'");
        }
    }

    return '';
}

function env_set(string $key, string $value): void
{
    $lines = file('.env', FILE_IGNORE_NEW_LINES);
    $found = false;
    foreach ($lines as $i => $line) {
        if (str_starts_with($line, $key.'=')) {
            $lines[$i] = $key.'='.$value;
            $found = true;
        }
    }
    if (! $found) {
        $lines[] = $key.'='.$value;
    }
    file_put_contents('.env', implode(PHP_EOL, $lines).PHP_EOL);
}

$b64 = fn (string $b) => rtrim(strtr(base64_encode($b), '+/', '-_'), '=');

// ---- settings for this computer ----------------------------------------------------
env_set('APP_URL', "http://localhost:{$port}");
env_set('TRUSTED_PROXIES', '');           // only for the Codespaces HTTPS proxy
env_set('DB_CONNECTION', 'sqlite');

if (env_get('APP_KEY') === '') {
    env_set('APP_KEY', 'base64:'.base64_encode(random_bytes(32)));
    ok('Created the app key');
}

if (env_get('VAPID_PUBLIC_KEY') === '' || env_get('VAPID_PRIVATE_KEY') === '') {
    $pub = $priv = null;
    // PHP's OpenSSL often lacks its config file on Windows; Node is installed anyway, so fall back to it
    $key = @openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1']);
    if ($key) {
        $ec = openssl_pkey_get_details($key)['ec'];
        $pad = fn (string $b) => str_pad($b, 32, "\0", STR_PAD_LEFT);
        $pub = $b64("\x04".$pad($ec['x']).$pad($ec['y']));
        $priv = $b64($pad($ec['d']));
    } else {
        $js = "const c=require('crypto');const k=c.generateKeyPairSync('ec',{namedCurve:'prime256v1'});"
            ."const j=k.privateKey.export({format:'jwk'});"
            ."const b=s=>Buffer.from(s,'base64url');"
            ."console.log(Buffer.concat([Buffer.from([4]),b(j.x),b(j.y)]).toString('base64url')+' '+j.d)";
        $out = trim((string) shell_exec('node -e '.escapeshellarg($js)));
        [$pub, $priv] = array_pad(explode(' ', $out), 2, null);
    }
    if (! $pub || ! $priv) {
        fail('Could not create push (VAPID) keys with PHP OpenSSL or Node.');
    }
    env_set('VAPID_PUBLIC_KEY', $pub);
    env_set('VAPID_PRIVATE_KEY', $priv);
    ok('Created push (VAPID) keys');
}

$passwordFile = 'storage/app/admin-password.txt';   // git-ignored
if (env_get('ADMIN_PASSWORD_HASH') === '') {
    $alphabet = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $password = '';
    for ($i = 0; $i < 16; $i++) {
        $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    // single quotes keep the $ signs of the bcrypt hash intact
    env_set('ADMIN_PASSWORD_HASH', "'".password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])."'");
    @mkdir(dirname($passwordFile), 0777, true);
    file_put_contents($passwordFile, $password.PHP_EOL);
    ok('Created the admin password');
}

// ---- database ---------------------------------------------------------------------
@mkdir('database', 0777, true);
if (! file_exists('database/database.sqlite')) {
    touch('database/database.sqlite');
}
passthru("{$php} artisan config:clear --no-interaction", $code);
passthru("{$php} artisan migrate --force --no-interaction", $code);
if ($code !== 0) {
    fail('The database migration failed (see the message above).');
}
ok('Database ready');

$saved = is_file($passwordFile) ? trim(file_get_contents($passwordFile)) : '(the one you set earlier)';
echo "\n=====================================================\n";
echo "  Dashboard : http://localhost:{$port}/dashboard\n";
echo "  Admin     : http://localhost:{$port}/admin/login\n";
echo "  Password  : {$saved}\n";
echo "=====================================================\n\n";
