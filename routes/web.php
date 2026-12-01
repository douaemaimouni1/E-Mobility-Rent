<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

use App\Http\Controllers\AuthController;

Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);

Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);

Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\AnnonceController;

Route::get('/annonces/{id}', [AnnonceController::class, 'show'])
    ->whereNumber('id')
    ->name('annonces.show');