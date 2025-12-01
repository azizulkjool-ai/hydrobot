<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', // <--- TAMBAHKAN INI (PENTING!)
        'tool_number',
        'nama_batch',
        'jenis_tanaman',
        'tanggal_tanam',
        'perkiraan_panen',
        'status',
    ];
}