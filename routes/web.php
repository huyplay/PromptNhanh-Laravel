<?php

use App\Http\Controllers\ComboController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\CreatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OgImageController;
use App\Http\Controllers\ExtensionApiController;
use App\Http\Controllers\ExtensionTokenController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ComboReviewController;
use App\Http\Controllers\Auth\SocialAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/explore', [ExploreController::class, 'index'])->name('explore.index');
Route::get('/category/{slug}', [ExploreController::class, 'byCategory'])->name('category.show');
Route::get('/combo/{slug}', [ComboController::class, 'show'])->name('combo.show');
Route::post('/combo/{slug}/unlock', [DownloadController::class, 'store'])
    ->middleware(['check.subscription', 'check.daily.download', 'throttle:30,1'])
    ->name('combo.unlock');
Route::get('/creator/{username}', [CreatorController::class, 'profile'])->name('creator.profile');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/pricing', PricingController::class)->name('pricing');
Route::view('/extension', 'pages.extension')->name('extension');
Route::get('/og/combo/{slug}', [OgImageController::class, 'combo'])->name('combo.og');
Route::prefix('/api/ext')->middleware(['throttle:90,1', 'extension.cors'])->group(function () {
    Route::options('/{any}', fn() => response('', 204))->where('any', '.*');
    Route::get('/search', [ExtensionApiController::class, 'search'])->name('api.ext.search');
    Route::get('/combo/{slug}', [ExtensionApiController::class, 'show'])->name('api.ext.combo');
    Route::post('/fill-variables', [ExtensionApiController::class, 'fillVariables'])->name('api.ext.fill-variables');
    Route::post('/smart-fill', [ExtensionApiController::class, 'smartFill'])->middleware('extension.token')->name('api.ext.smart-fill');
    Route::post('/ask-ai', [ExtensionApiController::class, 'askAi'])->middleware('extension.token')->name('api.ext.ask-ai');
    Route::post('/quality-score', [ExtensionApiController::class, 'qualityScore'])->middleware('extension.token')->name('api.ext.quality-score');
    Route::get('/me', [ExtensionTokenController::class, 'me'])->middleware('extension.token')->name('api.ext.me');
});
Route::get('/oauth/{provider}', [SocialAuthController::class, 'redirect'])
    ->middleware('guest')
    ->name('oauth.redirect');
Route::get('/oauth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->middleware('guest')
    ->name('oauth.callback');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/checkout/{slug}', [PaymentController::class, 'checkout'])->name('checkout');
    Route::get('/orders/{orderCode}', [PaymentController::class, 'show'])->name('orders.show');
    Route::post('/orders/{orderCode}/manual-approve', [PaymentController::class, 'manualApprove'])->name('orders.manual-approve');

    Route::get('/dashboard/library', [DashboardController::class, 'library'])->name('dashboard.library');
    Route::get('/dashboard/subscription', [DashboardController::class, 'subscription'])->name('dashboard.subscription');
    Route::get('/dashboard/notifications', [NotificationController::class, 'index'])->name('dashboard.notifications');
    Route::post('/dashboard/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('dashboard.notifications.read-all');
    Route::post('/dashboard/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('dashboard.notifications.read');
    Route::post('/dashboard/extension-tokens', [ExtensionTokenController::class, 'store'])->name('dashboard.extension-tokens.store');
    Route::delete('/dashboard/extension-tokens/{id}', [ExtensionTokenController::class, 'destroy'])->name('dashboard.extension-tokens.destroy');
    Route::get('/dashboard/collections', [CollectionController::class, 'index'])->name('dashboard.collections');
    Route::post('/dashboard/collections', [CollectionController::class, 'store'])->name('dashboard.collections.store');
    Route::post('/combo/{slug}/bookmark', [CollectionController::class, 'toggleCombo'])->name('combo.bookmark');

    Route::get('/dashboard/submit', [CreatorController::class, 'submit'])->name('dashboard.submit');
    Route::post('/dashboard/submit', [CreatorController::class, 'store'])->name('dashboard.submit.store');
    Route::get('/dashboard/my-prompts', [CreatorController::class, 'myPrompts'])->name('dashboard.my-prompts');

    Route::post('/combo/{slug}/review', [ReviewController::class, 'store'])->name('combo.review.store');
    Route::post('/creator/{username}/follow', [FollowController::class, 'toggle'])->name('creator.follow.toggle');

    Route::get('/admin/combos', [ComboReviewController::class, 'index'])->name('admin.combos');
    Route::post('/admin/combos/{comboId}/status', [ComboReviewController::class, 'updateStatus'])->name('admin.combos.status');
});

require __DIR__ . '/auth.php';
