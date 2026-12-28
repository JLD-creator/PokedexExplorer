<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pokemon extends Model
{
    protected $fillable = [
        'pokeapi_id',
        'name',
        'slug',
        'species_id',
        'generation_id',
        'form_name',
        'is_default',
        'height',
        'weight',
        'base_experience',
        'pokemon_order',
        'sprites',
        'cries',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'sprites' => 'array',
        'cries' => 'array',
    ];

    public function species(): BelongsTo
    {
        return $this->belongsTo(PokemonSpecies::class);
    }

    public function generation(): BelongsTo
    {
        return $this->belongsTo(Generation::class);
    }

    public function stats(): HasMany
    {
        return $this->hasMany(PokemonStat::class);
    }

    public function types(): BelongsToMany
    {
        return $this->belongsToMany(Type::class, 'pokemon_types')
            ->withPivot('slot');
    }

    public function abilities(): BelongsToMany
    {
        return $this->belongsToMany(
            Ability::class,
            'pokemon_abilities'
        )->withPivot('slot', 'is_hidden');
    }

    public function moves(): BelongsToMany
    {
        return $this->belongsToMany(Move::class, 'pokemon_moves')
            ->withPivot(
                'learn_method',
                'level_learned_at',
                'version_group'
            )
            ->withTimestamps();
    }
    public function favoritedBy(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'favorites')
        ->withTimestamps();
}
public function collections(): BelongsToMany
{
    return $this->belongsToMany(Collection::class, 'collection_pokemon')
        ->withTimestamps();
}
public function teams(): BelongsToMany
{
    return $this->belongsToMany(Team::class, 'team_pokemon')
        ->withPivot('position')
        ->withTimestamps();
}
public function captures(): HasMany
{
    return $this->hasMany(PokemonCapture::class);
}
}