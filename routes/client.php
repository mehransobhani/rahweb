<?php

use Illuminate\Support\Facades\Route;

Route::prefix("ticket")->name("ticket.")
    ->controller(\App\Http\Controllers\Client\TicketController::class)
    ->middleware([\App\Http\Middleware\UserIsRegularMiddleware::class, "auth"])
    ->group(function () {
        Route::get("/", "index")->name("index");
        Route::get("create", "create")->name("create");
        Route::post("store", "store")->name("store");
    });
