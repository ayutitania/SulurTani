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
        Schema::create('seed_varieties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plant_id')->constrained()->cascadeOnDelete();
            $table->string('variety_name');
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('days_to_harvest');
            $table->string('water_need');
            $table->string('rain_tolerance');
            $table->string('difficulty');
            $table->string('yield_estimate');
            $table->text('pros');
            $table->text('cons');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seed_varieties');
    }
};
