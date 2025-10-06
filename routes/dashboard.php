<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\ProductsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\ProfileController;

Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    // Dashboard Home
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Categories Routes
    Route::resource('categories', CategoriesController::class)
        ->names('dashboard.categories');

    // Soft Deletes Routes (Trash, Restore, Force Delete)
    Route::get('categories-trash', [CategoriesController::class, 'trash'])
        ->name('dashboard.categories.trash');

    Route::put('categories/{id}/restore', [CategoriesController::class, 'restore'])
        ->name('dashboard.categories.restore');

    Route::delete('categories/{id}/force-delete', [CategoriesController::class, 'forceDelete'])
        ->name('dashboard.categories.forceDelete');

    // ✅ Products Resource Routes
    Route::resource('products', ProductsController::class)
        ->names('dashboard.products');

        Route::get('profile/edit', [ProfileController::class, 'edit'])->name('dashboard.profile.edit');
Route::put('profile', [ProfileController::class, 'update'])->name('dashboard.profile.update');

});
