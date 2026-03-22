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
Route::get('/dashboard', [FirewallController::class, 'dashboard'])->name('firewall.dashboard');
Route::get('/offline', [FirewallController::class, 'offline'])->name('firewall.offline');

// API routes for device information
Route::prefix('api')->group(function () {
    Route::get('/device-info', [FirewallController::class, 'getDeviceInfo'])->name('api.device-info');
    Route::get('/measure-speed', [FirewallController::class, 'measureSpeed'])->name('api.measure-speed');
});
