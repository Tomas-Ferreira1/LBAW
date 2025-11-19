<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ProfileController;

// Home: Redireciona para login
Route::redirect('/', '/login');

// ---------------------------------------------------------
// ROTAS DE PERFIL (Apenas para utilizadores autenticados)
// ---------------------------------------------------------
Route::middleware('auth')->group(function () {
    
    // Controlador de Perfil
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'show')->name('profile.show');
        Route::get('/profile/edit', 'edit')->name('profile.edit');
        Route::put('/profile', 'update')->name('profile.update');
    });

    // Controlador de Logout (Só quem está logado pode fazer logout)
    Route::controller(LogoutController::class)->group(function () {
        Route::get('/logout', 'logout')->name('logout');
    });

    // Redirecionar /home para /profile
    Route::redirect('/home', '/profile');
});

// ---------------------------------------------------------
// ROTAS DE VISITANTES (Login e Registo)
// O middleware 'guest' impede utilizadores logados de entrarem aqui
// ---------------------------------------------------------
Route::middleware('guest')->group(function () {

    // Login
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'authenticate');
    });

    // Registo
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register');
    });
});