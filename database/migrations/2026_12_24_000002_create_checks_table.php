<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitor_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->boolean('is_up')->default(false);
            $table->text('error_message')->nullable();
            $table->timestamp('checked_at');
            // no created_at/updated_at, checked_at is enough
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checks');
    }
};
