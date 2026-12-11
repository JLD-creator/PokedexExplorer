<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Type extends Model
{
    protected $fillable = [
        'pokeapi_id',
        'name',
        'slug',
    ];

    public function pokemon(): BelongsToMany
    {
        return $this->belongsToMany(Pokemon::class, 'pokemon_types')
            ->withPivot('slot');
    }

    public function moves(): HasMany
    {
        return $this->hasMany(Move::class);
    }

public function attackingEffectiveness(): HasMany
{
    return $this->hasMany(
        TypeEffectiveness::class,
        'attacking_type_id'
    );
}

public function defendingEffectiveness(): HasMany
{
    return $this->hasMany(
        TypeEffectiveness::class,
        'defending_type_id'
    );
}

}