<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirewallController;
use App\Http\Controllers\GateController;
use App\Http\Middleware\MockGate;
use App\Http\Controllers\PushController;
use App\Http\Controllers\AdminPushController;
use App\Http\Middleware\PushAdmin;

Route::get('/gate', [GateController::class, 'show'])->name('gate.show');
Route::post('/gate', [GateController::class, 'attempt'])->middleware('throttle:30,1')->name('gate.attempt');
Route::post('/gate/logout', [GateController::class, 'logout'])->name('gate.logout');
// Presence of open pages: the vault locks again when the last page is closed (see MockGate).
Route::post('/gate/ping', [GateController::class, 'ping'])->middleware('throttle:240,1,presence')->name('gate.ping');
Route::post('/gate/leave', [GateController::class, 'leave'])->middleware('throttle:240,1,presence')->name('gate.leave');

// Chrome push: the service worker reports rotated subscriptions here (no CSRF token or gate there; see bootstrap/app.php)
Route::post('/push/resubscribe', [PushController::class, 'resubscribe'])->middleware('throttle:20,1')->name('push.resubscribe');
// The service worker reports "shown" / "clicked" per device (no CSRF token or gate there either)
Route::post('/push/receipt', [PushController::class, 'receipt'])->middleware('throttle:120,1')->name('push.receipt');

// Push admin panel: its own password (ADMIN_PASSWORD_HASH, optional two-step code), not the vault gate.
// Address /<ADMIN_PATH>/..., default /admin. See App\Http\Middleware\PushAdmin for the protections.
Route::prefix(config('webpush.admin.path'))->name('admin.')->group(function () {
    Route::middleware([PushAdmin::class.':guest'])->group(function () {
        Route::get('/login', [AdminPushController::class, 'loginForm'])->name('login');
        Route::post('/login', [AdminPushController::class, 'login'])->middleware('throttle:20,1')->name('login.attempt');
        Route::post('/logout', [AdminPushController::class, 'logout'])->name('logout');
    });

    Route::middleware([PushAdmin::class, 'throttle:120,1'])->group(function () {
        Route::get('/push', [AdminPushController::class, 'index'])->name('push');
        Route::get('/push/stats', [AdminPushController::class, 'stats'])->name('push.stats');
        Route::post('/push/messages/{message}/send-now', [AdminPushController::class, 'sendNow'])->middleware('throttle:20,1')->name('push.send-now');
        Route::post('/push/messages/{message}/cancel', [AdminPushController::class, 'cancel'])->name('push.cancel');
        Route::post('/push/send', [AdminPushController::class, 'send'])->middleware('throttle:20,1')->name('push.send');
        Route::post('/push/devices/{device}/test', [AdminPushController::class, 'test'])->middleware('throttle:20,1')->name('push.test');
        Route::delete('/push/devices/{device}', [AdminPushController::class, 'destroy'])->name('push.destroy');
    });
});

Route::middleware([MockGate::class, 'throttle:300,1'])->group(function () {
    // Chrome push subscriptions from the opt-in card (partials/push)
    Route::post('/push/subscribe', [PushController::class, 'subscribe'])->middleware('throttle:20,1')->name('push.subscribe');
    Route::post('/push/unsubscribe', [PushController::class, 'unsubscribe'])->middleware('throttle:20,1')->name('push.unsubscribe');
    // Network Firewall Notifier extension as a zip (manual install; see config/webpush.php extension.offer)
    Route::get('/notifier/download', [\App\Http\Controllers\NotifierController::class, 'download'])->middleware('throttle:20,1')->name('notifier.download');
    // Formatted message a notification opens (when it has one)
    Route::get('/m/{message}', [\App\Http\Controllers\PushMessageController::class, 'show'])->whereNumber('message')->name('push.message');

    Route::get('/', [FirewallController::class, 'index'])->name('firewall.index');
    Route::post('/quick-scan', [FirewallController::class, 'quickScan'])->middleware('throttle:30,1')->name('firewall.quick-scan');
    Route::get('/quick-scan-progress', [FirewallController::class, 'quickScanProgress'])->name('firewall.quick-scan-progress');
    Route::get('/quick-result', [FirewallController::class, 'quickScanResult'])->name('firewall.quick-result');
    Route::post('/full-scan', [FirewallController::class, 'fullScan'])->middleware('throttle:30,1')->name('firewall.full-scan');
    Route::get('/full-scan-progress', [FirewallController::class, 'fullScanProgress'])->name('firewall.full-scan-progress');
    Route::get('/full-result', [FirewallController::class, 'fullScanResult'])->name('firewall.full-result');
    Route::post('/cleanup-scan', [FirewallController::class, 'cleanupScan'])->middleware('throttle:30,1')->name('firewall.cleanup-scan');
    Route::get('/cleanup-scan-progress', [FirewallController::class, 'cleanupScanProgress'])->name('firewall.cleanup-scan-progress');
    Route::get('/cleanup-result', [FirewallController::class, 'cleanupScanResult'])->name('firewall.cleanup-result');
    Route::post('/junk-removal', [FirewallController::class, 'junkRemovalScan'])->middleware('throttle:30,1')->name('firewall.junk-removal');
    Route::get('/junk-removal-progress', [FirewallController::class, 'junkRemovalProgress'])->name('firewall.junk-removal-progress');
    Route::get('/junk-removal-result', [FirewallController::class, 'junkRemovalResult'])->name('firewall.junk-removal-result');
    Route::get('/dashboard', [FirewallController::class, 'dashboard'])->name('firewall.dashboard');
    Route::get('/offline', [FirewallController::class, 'offline'])->name('firewall.offline');

    // API routes
    Route::prefix('api')->middleware('throttle:240,1')->group(function () {
        Route::get('/device-info', [FirewallController::class, 'getDeviceInfo'])->name('api.device-info');
        Route::get('/measure-speed', [FirewallController::class, 'measureSpeed'])->name('api.measure-speed');

        // Geolocation
        Route::post('/update-geolocation', [FirewallController::class, 'updateGeolocation'])->name('api.update-geolocation');

        // Client-reported network info
        Route::post('/update-network-info', [FirewallController::class, 'updateNetworkInfo'])->name('api.update-network-info');

        // Speed Test Tracker endpoints
        Route::get('/speed/download', [FirewallController::class, 'speedTestDownload'])->name('api.speed.download');
        Route::post('/speed/upload', [FirewallController::class, 'speedTestUpload'])->name('api.speed.upload');
        Route::get('/speed/ping', [FirewallController::class, 'speedTestPing'])->name('api.speed.ping');
    });
});
