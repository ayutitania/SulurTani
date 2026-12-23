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
        Schema::create('stage_fertilizers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained('growth_stages')->cascadeOnDelete();
            $table->string('fertilizer_name');
            $table->enum('type', ['organik', 'anorganik']);
            $table->unsignedSmallInteger('trigger_day');
            $table->string('dosage');
            $table->text('application_method');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stage_fertilizers');
    }
};
