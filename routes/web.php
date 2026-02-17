<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProfileController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', function () {
    return redirect('/');
});

Route::get('reviews', [ReviewController::class, 'index'])->middleware(['auth', 'verified'])->name('reviews.index');

Route::patch('/setting', [SettingController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('setting.update');

require __DIR__.'/auth.php';
