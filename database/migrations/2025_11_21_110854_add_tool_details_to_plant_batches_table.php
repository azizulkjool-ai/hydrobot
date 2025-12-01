<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plant_batches', function (Blueprint $table) {
            // Pastikan kolom ini belum ada sebelum menambahkannya
            if (!Schema::hasColumn('plant_batches', 'tool_number')) {
                $table->integer('tool_number')->nullable()->after('id'); // 1 sampai 8
            }
            if (!Schema::hasColumn('plant_batches', 'perkiraan_panen')) {
                $table->date('perkiraan_panen')->nullable()->after('tanggal_tanam');
            }
        });
    }

    public function down(): void
    {
        Schema::table('plant_batches', function (Blueprint $table) {
            $table->dropColumn(['tool_number', 'perkiraan_panen']);
        });
    }
};