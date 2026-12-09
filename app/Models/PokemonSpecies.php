<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PokemonSpecies extends Model
{
    protected $fillable = [
        'pokeapi_id',
        'name',
        'generation_id',
        'evolves_from_species_id',
        'is_baby',
        'is_legendary',
        'is_mythical',
        'names',
        'flavor_text_entries',
    ];

    protected $casts = [
        'is_baby' => 'boolean',
        'is_legendary' => 'boolean',
        'is_mythical' => 'boolean',
        'names' => 'array',
        'flavor_text_entries' => 'array',
    ];

    public function generation(): BelongsTo
    {
        return $this->belongsTo(Generation::class);
    }

    public function evolvesFrom(): BelongsTo
    {
        return $this->belongsTo(
            PokemonSpecies::class,
            'evolves_from_species_id'
        );
    }

    public function pokemon(): HasMany
    {
        return $this->hasMany(Pokemon::class, 'species_id');
    }
}