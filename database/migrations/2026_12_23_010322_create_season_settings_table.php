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
        Schema::create('season_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('current_season', ['hujan', 'kemarau']);
            $table->json('rainy_months')->default(json_encode([11, 12, 1, 2, 3]));
            $table->json('dry_months')->default(json_encode([4, 5, 6, 7, 8, 9, 10]));
            $table->text('rainy_message')->nullable();
            $table->text('dry_message')->nullable();
            $table->boolean('auto_detect')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('season_settings');
    }
};
