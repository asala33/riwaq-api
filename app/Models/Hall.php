<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hall extends Model
{
    protected $fillable = [
        'slug',
        'label',
        'description',
    ];

    public function artifacts(): HasMany
    {
        return $this->hasMany(Artifact::class);
    }
}
