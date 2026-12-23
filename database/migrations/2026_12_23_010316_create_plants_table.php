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
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', ['sayur_buah', 'sayur_daun', 'buah_semusim', 'buah_tropis'])->index();
            $table->enum('altitude_zone', ['rendah', 'tinggi', 'keduanya'])->index();
            $table->enum('ideal_season', ['kemarau', 'hujan', 'sepanjang_tahun'])->index();
            $table->string('soil_ph', 20);
            $table->string('spacing_cm', 50);
            $table->string('sunlight');
            $table->string('image_path')->nullable();
            $table->text('summary');
            $table->text('bali_tips');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
