<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('growth_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plant_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('stage_order');
            $table->string('stage_name');
            $table->enum('stage_key', ['semai', 'vegetatif', 'bunga', 'buah', 'panen']);
            $table->unsignedSmallInteger('start_day');
            $table->unsignedSmallInteger('end_day');
            $table->text('care_guide');
            $table->json('common_issues');
            $table->timestamps();

            $table->unique(['plant_id', 'stage_order']);
            $table->unique(['plant_id', 'stage_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('growth_stages');
    }
};
