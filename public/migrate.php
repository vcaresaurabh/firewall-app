<?php
/**
 * Remote migration runner for shared hosting without SSH.
 * DELETE THIS FILE after running migrations!
 */

// Security: Only allow running with a specific token
$token = 'run-migrate-fw-2024';
if (!isset($_GET['token']) || $_GET['token'] !== $token) {
    http_response_code(403);
    die('Forbidden');
}

require __DIR__ . '/../firewall-app/vendor/autoload.php';
$app = require_once __DIR__ . '/../firewall-app/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->call('migrate', ['--force' => true]);

echo '<pre>';
echo $kernel->output();
echo '</pre>';
echo '<p><strong>Migrations complete. DELETE this file now!</strong></p>';
