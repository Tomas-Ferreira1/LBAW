<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FileController;

// Rota Principal (Main Page)

Route::get('/', [HomeController::class, 'index'])->name('home');

// Profile Routes only for Authenticated Users
Route::middleware('auth')->group(function () {

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'show')->name('profile.show');
        Route::get('/profile/edit', 'edit')->name('profile.edit');
        Route::put('/profile', 'update')->name('profile.update');
    });

    Route::controller(LogoutController::class)->group(function () {
        Route::get('/logout', 'logout')->name('logout');
    });

    // Exemplo: Rota para ver um post individual (para o link funcionar no card)
    Route::get('/posts/{id}', function ($id) {
        return "Detalhe do post " . $id;
    })->name('posts.show');


    // Controlador de Post
    Route::controller(PostController::class)->group(function () {
        Route::get('/post/create', 'create')->name('post.create');
        Route::post('/post/create', 'store')->name('post.store');
        Route::get('/post/{id}', 'show')->name('pages.post');
    });

     Route::controller(AdminController::class)->group(function () {
        Route::get('/admin', 'show')->name('pages.admin');
    });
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

Route::controller(PostController::class)->group(function () {
    Route::get('/post/{id}', 'show')->name('pages.post');
});

Route::post('/file/upload', [FileController::class, 'upload'])->name('upload');