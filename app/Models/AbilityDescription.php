<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbilityDescription extends Model
{
    protected $fillable = [
        'ability_id',
        'short_description',
        'detailed_description',
    ];

    public function ability(): BelongsTo
    {
        return $this->belongsTo(Ability::class);
    }
}
