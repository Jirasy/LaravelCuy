<?php

use App\Http\Controllers\HelloController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UtangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/hello', [HelloController::class, 'index'])->middleware('auth');

Route::get('/hitung_tenor', [UtangController::class, 'index']);
Route::post('/hitung_tenor', [UtangController::class, 'store']);
Route::get('/pinjam', [PinjamController::class, 'index'])->middleware('auth');
Route::post('/pinjam', [PinjamController::class, 'store'])->middleware('auth');

Route::get('/majors', [MajorController::class, 'index'])->name('majors.index');
Route::get('/majors/{major}', [MajorController::class, 'show'])->name('majors.show');

Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');

require __DIR__.'/auth.php';
