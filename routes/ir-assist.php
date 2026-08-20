<?php

use App\Http\Controllers\IrAssist\AiAssistantController;
use App\Http\Controllers\IrAssist\CaseController;
use App\Http\Controllers\IrAssist\DashboardController;
use App\Http\Controllers\IrAssist\FavouriteController;
use App\Http\Controllers\IrAssist\KeyPrincipleController;
use App\Http\Controllers\IrAssist\ProfileController;
use App\Http\Controllers\IrAssist\RecentViewController;
use App\Http\Controllers\IrAssist\TemplateController;
use App\Http\Controllers\IrAssist\ToolController;
use App\Http\Controllers\IrAssist\TopicController;
use App\Http\Controllers\IrAssistController;
use Illuminate\Support\Facades\Route;

Route::prefix('app')->name('ir-assist.')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/search', [CaseController::class, 'search'])->name('search');
    Route::get('/search/{case}', [CaseController::class, 'show'])->name('case-detail');
    Route::post('/search/{case}/favourite', [FavouriteController::class, 'toggle'])->name('favourites.toggle');

    Route::get('/ai-assistant', [AiAssistantController::class, 'index'])->name('ai-assistant');
    Route::post('/ai-assistant', [AiAssistantController::class, 'store'])->name('ai-assistant.store');

    Route::get('/key-principles', [KeyPrincipleController::class, 'index'])->name('key-principles');
    Route::get('/topics', [TopicController::class, 'index'])->name('topics');
    Route::get('/topics/{topic}', [TopicController::class, 'show'])->name('topics.show');
    Route::post('/topics/{topic}/favourite', [TopicController::class, 'toggleFavourite'])->name('topics.favourite');

    Route::get('/templates', [TemplateController::class, 'index'])->name('templates');
    Route::get('/templates/{template}/download', [TemplateController::class, 'download'])->name('templates.download');

    Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites');
    Route::get('/recent', [RecentViewController::class, 'index'])->name('recent');

    Route::get('/tools', [ToolController::class, 'index'])->name('tools');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/updates', fn () => app(IrAssistController::class)->placeholder('updates', 'Updates'))->name('updates');
    Route::get('/help', fn () => app(IrAssistController::class)->placeholder('help', 'Help & Support'))->name('help');
});
