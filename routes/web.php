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


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::controller(PostController::class)->group(function () {
        Route::get('/post/{id}', 'show')->name('post.show');
    });

Route::middleware('auth')->group(function () {

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile/{id}', 'show')->name('profile.show');
        Route::get('/profile/{id}/edit', 'edit')->name('profile.edit');
        Route::put('/profile/{id}', 'update')->name('profile.update');
    });

    Route::controller(LogoutController::class)->group(function () {
        Route::get('/logout', 'logout')->name('logout');
    });

    Route::get('/posts/{id}', function ($id) {
        return "Detalhe do post " . $id;
    })->name('posts.show');


    Route::controller(PostController::class)->group(function () {
        Route::get('/post/create', 'create')->name('post.create');
        Route::post('/post/create', 'store')->name('post.store');
        Route::get('/post/{id}/edit', 'edit')->name('post.edit');
        Route::delete('/post/{id}', 'destroy')->name('post.delete');
        Route::put('/post/{id}', 'update')->name('post.update');
    });

     Route::controller(AdminController::class)->group(function () {
        Route::get('/admin', 'show')->name('admin.show');
    });
});

Route::middleware('guest')->group(function () {

    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'authenticate');
    });

    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register');
    });
});

Route::post('/file/upload', [FileController::class, 'upload'])->name('upload');
