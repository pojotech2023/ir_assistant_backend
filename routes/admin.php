<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AiAssistantSettingController;
use App\Http\Controllers\Admin\CaseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PricingPlanController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [AdminAuthController::class, 'showForgot'])->name('forgot');
        Route::post('/forgot-password', [AdminAuthController::class, 'sendResetLink'])->name('forgot.submit');
        Route::get('/reset-password/{token}', [AdminAuthController::class, 'showReset'])->name('reset');
        Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])->name('reset.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

        Route::get('/cases', [CaseController::class, 'index'])->name('cases');
        Route::get('/cases/create', [CaseController::class, 'create'])->name('cases.create');
        Route::post('/cases', [CaseController::class, 'store'])->name('cases.store');
        Route::get('/cases/{case}/edit', [CaseController::class, 'edit'])->name('cases.edit');
        Route::put('/cases/{case}', [CaseController::class, 'update'])->name('cases.update');
        Route::delete('/cases/{case}', [CaseController::class, 'destroy'])->name('cases.destroy');

        Route::get('/topics', [TopicController::class, 'index'])->name('topics');
        Route::get('/topics/create', [TopicController::class, 'create'])->name('topics.create');
        Route::post('/topics', [TopicController::class, 'store'])->name('topics.store');
        Route::get('/topics/{topic}/edit', [TopicController::class, 'edit'])->name('topics.edit');
        Route::put('/topics/{topic}', [TopicController::class, 'update'])->name('topics.update');
        Route::delete('/topics/{topic}', [TopicController::class, 'destroy'])->name('topics.destroy');

        Route::get('/templates', [TemplateController::class, 'index'])->name('templates');
        Route::get('/templates/create', [TemplateController::class, 'create'])->name('templates.create');
        Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');
        Route::get('/templates/{template}/edit', [TemplateController::class, 'edit'])->name('templates.edit');
        Route::put('/templates/{template}', [TemplateController::class, 'update'])->name('templates.update');
        Route::delete('/templates/{template}', [TemplateController::class, 'destroy'])->name('templates.destroy');

        Route::get('/pricing-plans', [PricingPlanController::class, 'index'])->name('pricing-plans');
        Route::get('/pricing-plans/create', [PricingPlanController::class, 'create'])->name('pricing-plans.create');
        Route::post('/pricing-plans', [PricingPlanController::class, 'store'])->name('pricing-plans.store');
        Route::get('/pricing-plans/{pricingPlan}/edit', [PricingPlanController::class, 'edit'])->name('pricing-plans.edit');
        Route::put('/pricing-plans/{pricingPlan}', [PricingPlanController::class, 'update'])->name('pricing-plans.update');
        Route::delete('/pricing-plans/{pricingPlan}', [PricingPlanController::class, 'destroy'])->name('pricing-plans.destroy');

        Route::get('/ai-settings', [AiAssistantSettingController::class, 'edit'])->name('ai-settings');
        Route::put('/ai-settings', [AiAssistantSettingController::class, 'update'])->name('ai-settings.update');
    });
});
