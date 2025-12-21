<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\UserBlocked;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\UserController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/about', 'pages.about_us')->name('about');
Route::view('/contacts', 'pages.contacts')->name('contacts');
Route::view('/features', 'pages.features')->name('features');

Route::middleware(['auth', 'blocked'])->group(function () {

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/users/{user}', 'show')->name('profile.show');
        Route::put('/users/{user}', 'update')->name('profile.update');
        Route::get('/users/{user}/edit', 'edit')->name('profile.edit');
        Route::delete('/users/{user}', 'destroy')->name('profile.delete');
    });

    Route::post('/users/{user}/follow', [FollowController::class, 'store'])->name('profile.follow');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])->name('profile.unfollow');

    Route::controller(LogoutController::class)->group(function () {
        Route::get('/logout', 'logout')->name('logout');
    });

    Route::controller(PostController::class)->group(function () {
        Route::get('/post', 'create')->name('post.create');
        Route::post('/post', 'store')->name('post.store');
        Route::get('/post/{post}/edit', 'edit')->name('post.edit');
        Route::delete('/post/{post}', 'destroy')->name('post.delete'); 
        Route::put('/post/{post}', 'update')->name('post.update'); 
        Route::post('/post/{post}/vote', 'vote')->name('post.vote'); 
        Route::post('/post/{post}/hide', 'hide')->name('post.hide'); 
        Route::post('/post/{post}/unhide', 'unhide')->name('post.unhide'); 
    });

    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin/users', 'showUsers')->name('admin-users.show');
        Route::patch('/admin/users/block/{user}', 'blockOrUnblock')->name('admin-users.block');
        Route::delete('/admin/users/delete/{user}', 'destroy')->name('admin-users.delete'); 

        Route::get('/admin/tags', 'showTags')->name('admin-tags.show');
        Route::patch('/admin/tags/approve/{tag}', 'approveTags')->name('admin-tags.approve');
        Route::delete('/admin/tags/reject/{tag}', 'rejectTags')->name('admin-tags.reject'); 

        Route::get('/admin/reports', 'showReports')->name('admin-reports.show');
        Route::patch('/admin/reports/resolve/{report}', 'markReportAsResolved')->name('admin-reports.resolve');
    });

    Route::controller(TagController::class) -> group(function () {
        Route::get('/tags/propose', 'create')->name('tag.propose');
        Route::post('/tags/propose', 'store')->name('tag.store');
    });

    Route::controller(CommentController::class)->group(function () {
        Route::post('/comment', 'store')->name('comment.store');
        Route::put('/comment/{comment}', 'update')->name('comment.update');
        Route::delete('/comment/{comment}', 'destroy')->name('comment.delete'); 
        Route::get('/comment/{comment}/text', 'getText')->name('comment.getText');
        Route::patch('/comment/{comment}/hide', 'hide')->name('comment.hide'); 
        Route::patch('/comment/{comment}/unhide', 'unhide')->name('comment.unhide'); 
    });

    Route::controller(VoteController::class)->group(function () {
        Route::post('/vote', 'store')->name('vote.store');
        Route::put('/vote/{comment}', 'update')->name('vote.update'); 
        Route::delete('/vote/{comment}', 'destroy')->name('vote.delete'); 
    });

    
    Route::controller(ReportController::class)->group(function () {
        Route::get('/report/{report}', 'show')->name('report.show');
        Route::post('/report', 'store')->name('report.store');
    });

    Route::controller(NotificationController::class)->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.list');
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    }); 

    Route::post('/tags/toggle-follow', [FollowController::class, 'toggleFollowTag'])->name('tags.toggleFollow')->middleware('auth');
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

    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('/forgot-password', 'forgotpasswordForm')->name('password.forgot');
        Route::post('/update-password', 'resetpassword')->name('password.update');
        Route::get('/reset-password/{token}', 'resetpasswordForm')->name('password.reset');
    });
});

Route::controller(PostController::class)->group(function () {
    Route::get('/post/{post}', 'show')->name('post.show'); 
});

Route::post('/file/upload', [FileController::class, 'upload'])->name('upload');
Route::post('/send', [MailController::class, 'send'])->name('mail.send');

Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirect')->name('google-auth');
    Route::get('auth/google/call-back', 'callbackGoogle')->name('google-call-back');
});