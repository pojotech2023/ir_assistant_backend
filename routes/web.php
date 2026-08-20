<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageV2Controller;
use App\Http\Controllers\PricingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageV2Controller::class, 'home'])->name('ir-assist.landing');
Route::get('/classic', [PageController::class, 'home'])->name('ir-assist.landing.classic');

Route::prefix('new-design')->name('ir-assist.v2.')->group(function () {
    Route::get('/', [PageV2Controller::class, 'home'])->name('home');
    Route::get('/how-we-help', [PageV2Controller::class, 'howWeHelp'])->name('how-we-help');
    Route::get('/who-we-serve', [PageV2Controller::class, 'whoWeServe'])->name('who-we-serve');
    Route::get('/about', [PageV2Controller::class, 'about'])->name('about');
    Route::get('/ir-support', [PageV2Controller::class, 'irSupport'])->name('ir-support');
    Route::get('/pricing', [PageV2Controller::class, 'pricing'])->name('pricing');
    Route::get('/contact', [PageV2Controller::class, 'contact'])->name('contact');
    Route::post('/contact', [PageV2Controller::class, 'submitContact'])->name('contact.submit');
});

// Old standalone page URLs now redirect to their anchor section on the one-page home.
Route::get('/how-we-help', fn () => app(PageController::class)->section('how-we-help'))->name('pages.how-we-help');
Route::get('/who-we-serve', fn () => app(PageController::class)->section('who-we-serve'))->name('pages.who-we-serve');
Route::get('/about', fn () => app(PageController::class)->section('about'))->name('pages.about');
Route::get('/ir-support', fn () => app(PageController::class)->section('ir-support'))->name('pages.ir-support');
Route::get('/contact', fn () => app(PageController::class)->section('contact'))->name('pages.contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('pages.contact.submit');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('auth.social.redirect');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('auth.social.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.send');
});

Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
Route::get('/pricing/checkout/{plan}', [PricingController::class, 'checkout'])->middleware('auth')->name('pricing.checkout');
Route::post('/payment/callback', [PricingController::class, 'callback'])->name('payment.callback');
Route::get('/payment/return', [PricingController::class, 'return'])->name('payment.return');

require __DIR__.'/ir-assist.php';
require __DIR__.'/admin.php';
