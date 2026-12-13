<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('dishes', \App\Http\Controllers\Admin\DishController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)
        ->except(['create', 'store']);
    Route::get('/test', fn() => 'Soy admin');
    Route::resource('tables', \App\Http\Controllers\Admin\TableController::class)->except(['show']);
    Route::resource('shifts', \App\Http\Controllers\Admin\ShiftController::class)->except(['show']);
    Route::get('restaurant', [\App\Http\Controllers\Admin\RestaurantController::class, 'edit'])->name('restaurant.edit');
    Route::put('restaurant', [\App\Http\Controllers\Admin\RestaurantController::class, 'update'])->name('restaurant.update');
});

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/menu', [PublicController::class, 'menu'])->name('menu');
use App\Http\Controllers\ReservationController;   // ← arriba, con los otros use

Route::get('/reservations/new', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservations/check', [ReservationController::class, 'check'])->name('reservations.check');
Route::get('/reservations/confirm', [ReservationController::class, 'confirm'])->name('reservations.confirm');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservations/{reservation:locator}', [ReservationController::class, 'show'])->name('reservations.show');

require __DIR__ . '/auth.php';
