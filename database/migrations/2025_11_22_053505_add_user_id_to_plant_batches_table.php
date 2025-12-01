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
    Schema::table('plant_batches', function (Blueprint $table) {
        // Kita tambahkan kolom user_id setelah id
        // constrained() artinya nyambung ke tabel users
        // onDelete('cascade') artinya kalau user dihapus, datanya ikut hilang
        $table->foreignId('user_id')->after('id')->constrained()->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('plant_batches', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}
};
