<?php

use App\Http\Controllers\Api\BannerController;
use Illuminate\Support\Facades\Route;

Route::get('/banners', [BannerController::class, 'index'])
    ->name('api.banner.index');
