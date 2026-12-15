<?php

use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AdminAuthController::class, 'loginApi'])
    ->name('api.login')
    ->middleware('throttle:5,1');

Route::post('/register', [AdminAuthController::class, 'register'])
    ->name('api.register');

Route::get('/campaigns', [CampaignController::class, 'index'])->name('api.campaigns.index');
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('api.campaigns.show');

Route::post('/logout', [AdminAuthController::class, 'logoutApi'])->name('api.logout');
Route::get('/users-list', [UserController::class, 'getData'])->name('list-users');
Route::apiResource('/users', UserController::class);
Route::post('/campaigns', [CampaignController::class, 'store'])->name('api.campaigns.store');
Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('api.campaigns.update');
Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('api.campaigns.destroy');
