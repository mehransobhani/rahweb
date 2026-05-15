<?php

use Illuminate\Support\Facades\Route;

Route::prefix("admin")->name("admin.")->middleware([\App\Http\Middleware\UserIsAdminMiddleware::class,"auth"])->group(function () {
    Route::prefix("ticket")->name("ticket.")->controller(\App\Http\Controllers\Admin\TicketController::class)->group(function () {
        Route::get("/", "index")->name("index");
    });
});
