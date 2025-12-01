<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParameterTrigger extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tool_number',
        'parameter',
        'trigger_type',
        'target_value',
        'duration_seconds',
        'started_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'target_value' => 'float',
        'duration_seconds' => 'integer',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
