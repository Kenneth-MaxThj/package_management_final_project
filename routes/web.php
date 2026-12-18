<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageController as PackageController;

Route::get('/', function(){
    return view('welcome');
});

Route::get('/index', [PackageController::class, 'index'])->name('packages.index');
Route::get('/create', [PackageController::class, 'create'])->name('packages.create');
Route::post('/store', [PackageController::class, 'store'])->name('packages.store');
Route::post('/process', [PackageController::class, 'process'])->name('packages.process');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
