<?php

use Illuminate\Support\Facades\Route;

Route::prefix("auth")
    ->controller(\App\Http\Controllers\AuthController::class)
    ->group(function () {
    Route::get("login", "loginView")->name("login-view");
    Route::post("login", "login")->name("login");
    Route::get("register", "registerView")->name("register-view");
    Route::post("register", "register")->name("register");
});
