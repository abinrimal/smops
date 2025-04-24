<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserProfileController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// User profile CRUD routes (only for logged-in users)
Route::middleware('auth')->group(function () {
    // Custom route for user's profile
    Route::get('/my-profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/my-profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/my-profile', [UserProfileController::class, 'update'])->name('profile.update');
});
