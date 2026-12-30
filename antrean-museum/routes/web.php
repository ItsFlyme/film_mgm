<?php

use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieTitleController;
use App\Http\Controllers\PasswordRecoveryController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\StaffAccountController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');
Route::get('/antrean', [QueueController::class, 'index'])->name('queue.index');
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::get('/forgot-password', [PasswordRecoveryController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordRecoveryController::class, 'reset'])->name('password.recovery');
Route::get('/antrean/data', [QueueController::class, 'monitorData'])->name('queue.data');
Route::get('/antrean/ads', [QueueController::class, 'adsData'])->name('queue.ads.data');
Route::get('/antrean/ads/{ad}/image', [QueueController::class, 'adImage'])->name('queue.ads.image');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/antrean/kiosk', [QueueController::class, 'kiosk'])->name('queue.kiosk');
    Route::post('/antrean/store', [QueueController::class, 'store'])->name('queue.store');
    Route::get('/antrean/selesai', [QueueController::class, 'registrationComplete'])->name('queue.registration.complete');

    Route::get('/antrean/admin', [QueueController::class, 'admin'])->name('queue.admin');
    Route::get('/antrean/admin/film-titles', [MovieTitleController::class, 'index'])->name('queue.film-titles.index');
    Route::post('/antrean/admin/film-titles', [MovieTitleController::class, 'store'])->name('queue.film-titles.store');
    Route::patch('/antrean/admin/film-titles/{movieTitle}', [MovieTitleController::class, 'update'])->name('queue.film-titles.update');
    Route::patch('/antrean/admin/film-titles/{movieTitle}/toggle', [MovieTitleController::class, 'toggle'])->name('queue.film-titles.toggle');
    Route::delete('/antrean/admin/film-titles/{movieTitle}', [MovieTitleController::class, 'destroy'])->name('queue.film-titles.destroy');
    Route::get('/antrean/admin/ads', [QueueController::class, 'manageAds'])->name('queue.ads.manage');
    Route::get('/antrean/admin/account-settings', [AccountSettingsController::class, 'edit'])->name('queue.account-settings.edit');
    Route::patch('/antrean/admin/account-settings/profile', [AccountSettingsController::class, 'updateProfile'])->name('queue.account-settings.profile');
    Route::patch('/antrean/admin/account-settings/password', [AccountSettingsController::class, 'updatePassword'])->name('queue.account-settings.password');
    Route::post('/antrean/admin/account-settings/recovery-code', [AccountSettingsController::class, 'generateRecoveryCode'])->name('queue.account-settings.recovery-code');
    Route::get('/antrean/admin/data', [QueueController::class, 'getData'])->name('queue.admin.data');
    Route::post('/antrean/admin/ads', [QueueController::class, 'storeAd'])->name('queue.ads.store');
    Route::patch('/antrean/admin/ads/{ad}/toggle', [QueueController::class, 'toggleAd'])->name('queue.ads.toggle');
    Route::delete('/antrean/admin/ads/{ad}', [QueueController::class, 'destroyAd'])->name('queue.ads.destroy');
    Route::post('/antrean/call-next', [QueueController::class, 'callNext'])->name('queue.call');
    Route::delete('/antrean/delete/{id}', [QueueController::class, 'destroy'])->name('queue.destroy');
    Route::delete('/antrean/delete-all', [QueueController::class, 'destroyAll'])->name('queue.destroyAll');
    Route::patch('/antrean/admin/queue/{id}', [QueueController::class, 'updateTodayQueue'])->name('queue.admin.queue.update');
    Route::get('/antrean/admin/history', [QueueController::class, 'history'])->name('queue.history');
    Route::delete('/antrean/admin/history', [QueueController::class, 'destroyHistoryAll'])->name('queue.history.destroy-all');
    Route::delete('/antrean/admin/history/month/{month}', [QueueController::class, 'destroyHistoryMonth'])
        ->where('month', '\d{4}-\d{2}')
        ->name('queue.history.destroy-month');
    Route::get('/antrean/admin/history/export', [QueueController::class, 'exportHistory'])->name('queue.history.export');

    Route::middleware('can:manage-accounts')->prefix('/antrean/admin/accounts')->name('queue.accounts.')->group(function () {
        Route::get('/', [StaffAccountController::class, 'index'])->name('index');
        Route::post('/', [StaffAccountController::class, 'store'])->name('store');
        Route::patch('/{user}', [StaffAccountController::class, 'update'])->name('update');
        Route::delete('/{user}', [StaffAccountController::class, 'destroy'])->name('destroy');
    });
});
