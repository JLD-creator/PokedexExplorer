<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ability extends Model
{
    protected $fillable = [
        'pokeapi_id',
        'name',
        'effect_entries',
        'names',
    ];

    protected $casts = [
        'effect_entries' => 'array',
        'names' => 'array',
    ];

    public function pokemon(): BelongsToMany
    {
        return $this->belongsToMany(
            Pokemon::class,
            'pokemon_abilities'
        )->withPivot('slot', 'is_hidden');
    }
}