<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PokemonCapture extends Model
{
    protected $fillable = [
        'user_id',
        'pokemon_id',
        'captured_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'captured_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pokemon(): BelongsTo
    {
        return $this->belongsTo(Pokemon::class);
    }
}