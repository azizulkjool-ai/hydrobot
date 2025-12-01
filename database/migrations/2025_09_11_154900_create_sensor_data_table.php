<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_data', function (Blueprint $table) {
            $table->id();
            
            // 1. KOLOM KUNCI (Supaya data tidak tertukar)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Punya Petani Siapa?
            $table->integer('tool_number'); // Alat Nomor Berapa? (1-8)

            // 2. DATA SENSOR (5 Parameter Baru)
            $table->float('ph');
            $table->integer('tds');
            $table->float('suhu');      // Suhu Lingkungan/Air
            $table->float('level_air'); // Ketinggian Air (%)
            $table->float('cahaya');    // Intensitas Cahaya (%)
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_data');
    }
};