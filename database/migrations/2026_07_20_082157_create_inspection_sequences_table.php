<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_sequences', function (Blueprint $table) {
            $table->id();
            $table->enum('main_category', ['Piping', 'Frame']);
            $table->string('sub_category');
            $table->string('activity');
            $table->string('unit');
            $table->integer('preparation_minutes')->default(10);
            $table->integer('item_check_minutes')->default(30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_sequences');
    }
};
