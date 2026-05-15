<?php

use Illuminate\Support\Facades\Route;

require __DIR__ . '/client.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';

Route::get("web-service", [\App\Http\Controllers\Admin\WebServiceController::class,"index"])->name("web-service");
