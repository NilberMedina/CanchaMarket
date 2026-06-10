<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CanchaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// Rutas de Canchas
Route::get('/canchas', [CanchaController::class, 'index'])->name('canchas.index');
Route::get('/canchas/{cancha}', [CanchaController::class, 'show'])->name('canchas.show');
Route::get('/api/canchas/search', [CanchaController::class, 'search'])->name('canchas.search');

Route::get('/owner', function () {
    return view('homes.owner');
})->middleware(['role:owner']);

Route::get('/admin', function () {
    return view('homes.admin');
})->middleware(['role:admin']);

Route::get('/dashboard', function () {
    return view('home');
})->middleware(['role:user,owner,admin']);

Route::get('/page2', function () {
    return view('secondary');
});

Route::get('/welcome', function () {
    return view('welcome');
});
