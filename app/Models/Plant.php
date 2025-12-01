<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plant extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_batch_id',
        'gully_id',
        'slot_id',
        'nama_tanaman',
        'tanggal_pindah_tanam',
        'status',
    ];

    /**
     * Setiap tanaman pasti tergabung dalam satu batch.
     */
    public function plantBatch(): BelongsTo
    {
        return $this->belongsTo(PlantBatch::class);
    }
}
