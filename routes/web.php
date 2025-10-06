<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('front.home');

require __DIR__.'/auth.php';
require __DIR__.'/dashboard.php';
