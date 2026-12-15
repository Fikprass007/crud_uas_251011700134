<?php

use App\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CampaignController::class, 'home'])
    ->name('home');

Route::get('/campaign', [CampaignController::class, 'index'])
    ->name('campaign.index');

Route::view('/about', 'page.about')
    ->name('about');

Route::view('/contact', 'page.contact')
    ->name('contact');