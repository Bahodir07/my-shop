<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// 1. ПУБЛИЧНЫЕ МАРШРУТЫ (видят все)
Route::get('/', function () {
    return view('welcome');
});
Route::get('/catalog', [PageController::class, 'index'])->name('catalog');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth','admin'])->group(function () {

//    Route::get('/catalog', [PageController::class, 'index'])->name('catalog'); // Добавил имя маршруту
    Route::get('/product/create', [PageController::class, 'create']);
    Route::post('/product', [PageController::class, 'store']);
    Route::get('/product/{id}/edit', [PageController::class, 'edit']);
    Route::put('/product/{id}', [PageController::class, 'update']);
    Route::delete('/product/{id}', [PageController::class, 'destroy']);

});

require __DIR__ . '/auth.php';
