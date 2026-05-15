<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ticket_web_service_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id');
            $table->integer('status_code');
            $table->string('response');
            $table->boolean('can_retry')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_web_service_logs');
    }
};
