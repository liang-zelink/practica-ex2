<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/equipos');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
});