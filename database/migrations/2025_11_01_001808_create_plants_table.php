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
            
            // Relasi ke batch mana tanaman ini tergabung
            $table->foreignId('plant_batch_id')->constrained('plant_batches')->onDelete('cascade');
            
            // Ini adalah "nomor kursi" seperti di bioskop
            $table->string('gully_id'); // ID Pipa (misal: 'A', 'B', 'C')
            $table->integer('slot_id'); // Nomor Lubang (misal: 1, 2, 3)
            
            $table->string('nama_tanaman'); // Nama spesifik, misal "Selada Merah 1"
            $table->date('tanggal_pindah_tanam');
            $table->string('status')->default('growing'); // misal: growing, harvested
            
            $table->timestamps();

            // Memastikan tidak ada tanaman ganda di satu lubang
            $table->unique(['gully_id', 'slot_id', 'plant_batch_id']);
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