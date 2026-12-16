<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
       public function description(): HasOne
    {
        return $this->hasOne(AbilityDescription::class);
    }
}
