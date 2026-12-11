<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TypeEffectiveness extends Model
{
    protected $fillable = [
        'generation_id',
        'attacking_type_id',
        'defending_type_id',
        'multiplier',
    ];

    protected function casts(): array
    {
        return [
            'multiplier' => 'decimal:2',
        ];
    }

    public function generation(): BelongsTo
    {
        return $this->belongsTo(Generation::class);
    }

    public function attackingType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'attacking_type_id');
    }

    public function defendingType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'defending_type_id');
    }
}