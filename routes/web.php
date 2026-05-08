<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin/login');
});

Route::prefix('admin')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [LoginController::class, 'show'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.attempt');
    });

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->middleware('auth:admin')
        ->name('logout');

    Route::get('/home', function () {
        return redirect()->route('dashboard');
    })->middleware('auth:admin')->name('home');

    Route::get('/articles', [ArticleController::class, 'index'])
        ->middleware('auth:admin')
        ->name('admin.article.index');
    Route::get('/articles/data', [ArticleController::class, 'data'])
        ->middleware('auth:admin')
        ->name('admin.article.data');
    Route::get('/articles/export', [ArticleController::class, 'export'])
        ->middleware('auth:admin')
        ->name('admin.article.export');
    Route::get('/articles/{id}/view', [ArticleController::class, 'show'])
        ->middleware('auth:admin')
        ->name('admin.article.show');

    Route::get('/categories', [CategoryController::class, 'index'])
        ->middleware('auth:admin')
        ->name('admin.category.index');
    Route::get('/categories/data', [CategoryController::class, 'data'])
        ->middleware('auth:admin')
        ->name('admin.category.data');

    Route::get('/sub-categories', [CategoryController::class, 'subCategoryIndex'])
        ->middleware('auth:admin')
        ->name('admin.sub-category.index');
    Route::get('/sub-categories/data', [CategoryController::class, 'subCategoryData'])
        ->middleware('auth:admin')
        ->name('admin.sub-category.data');

    Route::get('/orders', [OrderController::class, 'index'])
        ->middleware('auth:admin')
        ->name('admin.order.index');
    Route::get('/orders/data', [OrderController::class, 'data'])
        ->middleware('auth:admin')
        ->name('admin.order.data');
    Route::get('/orders/export', [OrderController::class, 'export'])
        ->middleware('auth:admin')
        ->name('admin.order.export');
    Route::get('/orders/{id}/view', [OrderController::class, 'show'])
        ->middleware('auth:admin')
        ->name('admin.order.show');

    Route::get('/users', [UserController::class, 'index'])
        ->middleware('auth:admin')
        ->name('admin.user.index');
    Route::get('/users/data', [UserController::class, 'data'])
        ->middleware('auth:admin')
        ->name('admin.user.data');

    Route::get('/banners', [BannerController::class, 'index'])
        ->middleware('auth:admin')
        ->name('admin.banner.index');
    Route::get('/banners/create', [BannerController::class, 'create'])
        ->middleware('auth:admin')
        ->name('admin.banner.create');
    Route::post('/banners', [BannerController::class, 'store'])
        ->middleware('auth:admin')
        ->name('admin.banner.store');
    Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])
        ->middleware('auth:admin')
        ->name('admin.banner.edit');
    Route::put('/banners/{banner}', [BannerController::class, 'update'])
        ->middleware('auth:admin')
        ->name('admin.banner.update');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])
        ->middleware('auth:admin')
        ->name('admin.banner.destroy');

    Route::view('/', 'dashboard')->middleware('auth:admin')->name('dashboard');
});
