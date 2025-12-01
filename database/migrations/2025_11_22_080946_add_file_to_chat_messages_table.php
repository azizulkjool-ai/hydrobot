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
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('message'); // Lokasi file di server
            $table->string('file_type')->nullable()->after('file_path'); // image, pdf, excel
            $table->string('original_name')->nullable()->after('file_type'); // Nama asli file
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_type', 'original_name']);
        });
    }
};
