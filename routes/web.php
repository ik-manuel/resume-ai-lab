<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authenticated user routes
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/create',           [ReviewController::class, 'create'])
             ->name('create');

        Route::post('/',                [ReviewController::class, 'store'])
             ->middleware('check.limit')
             ->name('store');

        Route::get('/{review}',         [ReviewController::class, 'show'])
             ->name('show');

        Route::get('/{review}/status',  [ReviewController::class, 'status'])
             ->name('status');
    });
});

// Admin routes
Route::middleware(['auth', 'admin'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {

    Route::get('/', [AdminDashboardController::class, 'index'])
         ->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])
         ->name('users.index');

    Route::patch('/users/{user}/plan', [AdminUserController::class, 'updatePlan'])
         ->name('users.update-plan');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
