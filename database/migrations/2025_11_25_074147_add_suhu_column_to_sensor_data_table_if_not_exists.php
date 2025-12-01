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
        Schema::table('sensor_data', function (Blueprint $table) {
            // Tambahkan kolom suhu jika belum ada
            if (!Schema::hasColumn('sensor_data', 'suhu')) {
                $table->float('suhu')->nullable()->after('tds');
            }
            // Pastikan kolom level_air dan cahaya ada
            if (!Schema::hasColumn('sensor_data', 'level_air')) {
                $table->float('level_air')->nullable()->after('suhu');
            }
            if (!Schema::hasColumn('sensor_data', 'cahaya')) {
                $table->float('cahaya')->nullable()->after('level_air');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensor_data', function (Blueprint $table) {
            if (Schema::hasColumn('sensor_data', 'suhu')) {
                $table->dropColumn('suhu');
            }
        });
    }
};
