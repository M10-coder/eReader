<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('register/', [\App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register/', [\App\Http\Controllers\AuthController::class,'storeUser']);
Route::get('login', [\App\Http\Controllers\AuthController::class,'showLoginForm'])->name('login');
