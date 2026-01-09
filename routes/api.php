<?php

use App\Http\Controllers\CloudflareAnalyticsController;
use App\Http\Controllers\VisitorTrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Cloudflare Analytics API (backup/legacy)
Route::get('/visitor-stats-cloudflare', [CloudflareAnalyticsController::class, 'getVisitorStats'])->name('api.visitor-stats-cloudflare');
Route::post('/visitor-stats/clear-cache', [CloudflareAnalyticsController::class, 'clearCache'])->name('api.visitor-stats.clear-cache');

// Custom Visitor Tracking (primary - with bot detection)
Route::post('/track-visitor', [VisitorTrackingController::class, 'track'])->name('api.track-visitor');
Route::get('/visitor-stats', [VisitorTrackingController::class, 'stats'])->name('api.visitor-stats');
