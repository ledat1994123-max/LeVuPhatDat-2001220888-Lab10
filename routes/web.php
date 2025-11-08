<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TinTucController;

// Routes cho người dùng thông thường
Route::get('/', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/tin/{id}', [TinTucController::class, 'show'])->name('tin.show');

// Routes cho trang quản trị (Bài tập 06)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/tin-tuc', [TinTucController::class, 'adminIndex'])->name('tintuc.index');
    Route::get('/tin-tuc/create', [TinTucController::class, 'adminCreate'])->name('tintuc.create');
    Route::get('/tin-tuc/{id}/edit', [TinTucController::class, 'adminEdit'])->name('tintuc.edit');
});
