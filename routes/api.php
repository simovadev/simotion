<?php

use App\Http\Controllers\CloudflareAnalyticsController;
use App\Http\Controllers\VisitorTrackingController;
use App\Http\Controllers\SimotionController;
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

// =====================================
// Simotion API - Animation Embed System
// =====================================
Route::prefix('simotion')->group(function () {
    // Projects CRUD
    Route::get('/projects', [SimotionController::class, 'index'])->name('simotion.projects.index');
    Route::post('/projects', [SimotionController::class, 'store'])->name('simotion.projects.store');
    Route::get('/projects/{projectId}/config', [SimotionController::class, 'getConfig'])->name('simotion.projects.config');
    Route::put('/projects/{projectId}', [SimotionController::class, 'update'])->name('simotion.projects.update');
    Route::delete('/projects/{projectId}', [SimotionController::class, 'destroy'])->name('simotion.projects.destroy');

    // Animations
    Route::post('/projects/{projectId}/animations', [SimotionController::class, 'saveAnimations'])->name('simotion.projects.animations');
    Route::post('/projects/{projectId}/model3d', [SimotionController::class, 'saveModel3d'])->name('simotion.projects.model3d');

    // Embed code
    Route::get('/projects/{projectId}/embed', [SimotionController::class, 'getEmbed'])->name('simotion.projects.embed');

    // HTML Proxy (CORS bypass)
    Route::get('/proxy-html', [SimotionController::class, 'proxyHtml'])->name('simotion.proxy-html');

    // HTML Proxy with CSS inlining (CORS bypass + performance)
    Route::get('/proxy-inlined', [SimotionController::class, 'proxyHtmlWithInlinedCSS'])->name('simotion.proxy-inlined');

    // Full Reverse Proxy (CORS bypass for ALL resources - supports all HTTP methods)
    Route::any('/proxy-full', [SimotionController::class, 'proxyFullReverseProxy'])->name('simotion.proxy-full');

    // Clear cache for specific URL
    Route::delete('/cache', [SimotionController::class, 'clearCache'])->name('simotion.cache.clear');
});
