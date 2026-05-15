<?php


Route::prefix("api")->name("api.")->group(function () {
    Route::prefix("ticket")->name("ticket.")->controller(\App\Http\Controllers\Client\TicketController::class)->middleware([\App\Http\Middleware\UserIsRegularMiddleware::class,"auth"])->group(function () {
        Route::get("/", "dataTable")->name("dataTable");
        Route::get("/{id}", "view")->name("view");
    });
    Route::prefix("admin")->name("admin.")->group(function () {
        Route::prefix("ticket")->name("ticket.")->controller(\App\Http\Controllers\Admin\TicketController::class)->group(function () {
            Route::get("/", "dataTable")->name("dataTable");
            Route::get("{id}", "view")->name("view");
            Route::patch("{ticketId}/reject", "reject")->name("reject");
            Route::patch("{ticketId}/accept", "accept")->name("accept");
            Route::post("bulk-accept", "bulkAccept")->name("bulk.accept");
        });
    });
});

