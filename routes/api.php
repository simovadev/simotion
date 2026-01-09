<?php

use App\Http\Controllers\CloudflareAnalyticsController;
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

// Cloudflare Analytics API
Route::get('/visitor-stats', [CloudflareAnalyticsController::class, 'getVisitorStats'])->name('api.visitor-stats');
Route::post('/visitor-stats/clear-cache', [CloudflareAnalyticsController::class, 'clearCache'])->name('api.visitor-stats.clear-cache');
