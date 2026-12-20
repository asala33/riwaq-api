<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artifact extends Model
{
    protected $fillable = [
        'hall_id',
        'title',
        'period',
        'location',
        'description',
        'image_path',
        'highlights',
    ];

    protected $casts = [
        'highlights' => 'array',
    ];

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class);
    }
}
