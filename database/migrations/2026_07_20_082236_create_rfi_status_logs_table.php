<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfi_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfi_id')->constrained()->onDelete('cascade');
            $table->enum('previous_status', ['Queued', 'In-Progress', 'Closed'])->nullable();
            $table->enum('current_status', ['Queued', 'In-Progress', 'Closed']);
            $table->timestamp('changed_at');
            $table->timestamps();

            $table->index(['rfi_id', 'changed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfi_status_logs');
    }
};
