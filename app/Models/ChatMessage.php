<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'message', 'file_path', 'file_type', 'original_name'];

    // Relasi ke User (supaya tau nama pengirim)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}