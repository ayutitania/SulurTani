<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('season_settings', function (Blueprint $table) {
            $table->string('reference_note')->nullable()->after('dry_message');
        });

        DB::table('season_settings')
            ->whereNull('reference_note')
            ->update(['reference_note' => 'Acuan Klimatologi BMKG Bali 2026']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('season_settings', function (Blueprint $table) {
            $table->dropColumn('reference_note');
        });
    }
};
