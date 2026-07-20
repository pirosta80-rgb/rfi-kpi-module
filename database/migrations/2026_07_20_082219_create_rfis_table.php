<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('sequence_id')->constrained('inspection_sequences')->onDelete('cascade');

            $table->string('rfi_number')->unique();
            $table->integer('total_unit')->default(1);

            $table->enum('status', ['Queued', 'In-Progress', 'Closed'])->default('Queued');
            $table->enum('inspection_result', ['Pending', 'Good', 'Not Good'])->default('Pending');
            $table->boolean('is_reinspection')->default(false);
            $table->foreignId('parent_rfi_id')->nullable()->constrained('rfis')->onDelete('set null');

            $table->integer('snap_prep_minutes');
            $table->integer('snap_check_minutes');
            $table->integer('snap_total_target_minutes');

            $table->enum('sla_status', ['On Target', 'Off Target'])->nullable();

            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('inspected_by')->nullable()->constrained('users');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['project_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfis');
    }
};
