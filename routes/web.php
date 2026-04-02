<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirewallController;

Route::get('/', [FirewallController::class, 'index'])->name('firewall.index');
Route::post('/quick-scan', [FirewallController::class, 'quickScan'])->name('firewall.quick-scan');
Route::get('/quick-scan-progress', [FirewallController::class, 'quickScanProgress'])->name('firewall.quick-scan-progress');
Route::get('/quick-result', [FirewallController::class, 'quickScanResult'])->name('firewall.quick-result');
Route::post('/full-scan', [FirewallController::class, 'fullScan'])->name('firewall.full-scan');
Route::get('/full-scan-progress', [FirewallController::class, 'fullScanProgress'])->name('firewall.full-scan-progress');
Route::get('/full-result', [FirewallController::class, 'fullScanResult'])->name('firewall.full-result');
Route::post('/cleanup-scan', [FirewallController::class, 'cleanupScan'])->name('firewall.cleanup-scan');
Route::get('/cleanup-scan-progress', [FirewallController::class, 'cleanupScanProgress'])->name('firewall.cleanup-scan-progress');
Route::get('/cleanup-result', [FirewallController::class, 'cleanupScanResult'])->name('firewall.cleanup-result');
Route::post('/junk-removal', [FirewallController::class, 'junkRemovalScan'])->name('firewall.junk-removal');
Route::get('/junk-removal-progress', [FirewallController::class, 'junkRemovalProgress'])->name('firewall.junk-removal-progress');
Route::get('/junk-removal-result', [FirewallController::class, 'junkRemovalResult'])->name('firewall.junk-removal-result');
Route::get('/dashboard', [FirewallController::class, 'dashboard'])->name('firewall.dashboard');
Route::get('/offline', [FirewallController::class, 'offline'])->name('firewall.offline');

// API routes
Route::prefix('api')->group(function () {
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
