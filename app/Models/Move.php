<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Move extends Model
{
    protected $fillable = [
        'pokeapi_id',
        'name',
        'type_id',
        'damage_class',
        'target',
        'power',
        'pp',
        'accuracy',
        'priority',
        'effect_entries',
        'names',
    ];

    protected $casts = [
        'effect_entries' => 'array',
        'names' => 'array',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function pokemon(): BelongsToMany
    {
        return $this->belongsToMany(Pokemon::class, 'pokemon_moves')
            ->withPivot(
                'learn_method',
                'level_learned_at',
                'version_group'
            )
            ->withTimestamps();
    }
}