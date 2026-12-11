<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Generation extends Model
{
    protected $fillable = [
        'pokeapi_id',
        'name',
    ];

    public function species(): HasMany
    {
        return $this->hasMany(PokemonSpecies::class);
    }

    public function pokemon(): HasMany
    {
        return $this->hasMany(Pokemon::class);
    }

public function typeEffectivenesses(): HasMany
{
    return $this->hasMany(TypeEffectiveness::class);
}

}