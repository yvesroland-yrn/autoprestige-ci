<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/voitures', [ShopController::class, 'index'])->name('cars.index');
Route::get('/voitures/{slug}', [ShopController::class, 'show'])->name('cars.show');
Route::get('/showroom/{slug?}', [ShopController::class, 'showroom'])->name('showroom');
Route::get('/comparer', [ShopController::class, 'compare'])->name('compare');
Route::get('/contact', [ShopController::class, 'contact'])->name('contact');
Route::post('/reservation', [ShopController::class, 'reserve'])->name('reserve')->middleware('throttle:10,1');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::middleware(AdminAuth::class)->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/voitures/nouvelle', [AdminController::class, 'create'])->name('cars.create');
        Route::post('/voitures', [AdminController::class, 'store'])->name('cars.store');
        Route::get('/voitures/{car}/modifier', [AdminController::class, 'edit'])->name('cars.edit');
        Route::put('/voitures/{car}', [AdminController::class, 'update'])->name('cars.update');
        Route::delete('/voitures/{car}', [AdminController::class, 'destroy'])->name('cars.destroy');
        Route::patch('/reservations/{reservation}', [AdminController::class, 'reservationStatus'])->name('reservations.status');
    });
});
