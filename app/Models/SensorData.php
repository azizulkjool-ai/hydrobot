<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $table = 'sensor_data';

    protected $fillable = [
        'user_id',
        'tool_number', // <--- TAMBAHKAN INI JUGA
        'ph',
        'tds',
        'suhu',
        'level_air',
        'cahaya',
    ];
}