<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/dashboard', 'dashboard');
Route::view('/home', 'admin.index');

// Route::get('/home', [HomeController::class,'index']);

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');



Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/admin/{product}/edit', [HomeController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/{product}', [HomeController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{product}', [HomeController::class, 'destroy'])->name('admin.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
