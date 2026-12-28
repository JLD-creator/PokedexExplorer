<?php

namespace App\Services;

use App\Models\Type;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TypeEffectivenessService
{
    /**
     * Calcula la efectividad de un tipo atacante
     * contra uno o varios tipos defensores.
     *
     * Devuelve null si la combinación no existe
     * en la generación seleccionada.
     */
    public function calculate(
        int $attackingTypeId,
        array $defendingTypeIds,
        int $generationId
    ): ?float {
        $defendingTypeIds = array_values(
            array_unique($defendingTypeIds)
        );

        if (empty($defendingTypeIds)) {
            throw new InvalidArgumentException(
                'Debes indicar al menos un tipo defensor.'
            );
        }

        $multipliers = DB::table('type_effectivenesses')
            ->where('generation_id', $generationId)
            ->where('attacking_type_id', $attackingTypeId)
            ->whereIn('defending_type_id', $defendingTypeIds)
            ->pluck('multiplier', 'defending_type_id');

        if ($multipliers->count() !== count($defendingTypeIds)) {
            return null;
        }

        $total = 1.0;

        foreach ($defendingTypeIds as $defendingTypeId) {
            $total *= (float) $multipliers[$defendingTypeId];
        }

        return $total;
    }

    /**
     * Obtiene el resumen defensivo de uno o varios
     * tipos Pokémon para una generación concreta.
     */
    public function defensiveSummary(
        array $defendingTypeIds,
        int $generationId
    ): array {
        $summary = [
            'weaknesses' => [],
            'resistances' => [],
            'immunities' => [],
            'normal' => [],
        ];

        $defendingTypeIds = array_values(
            array_unique($defendingTypeIds)
        );

        if (empty($defendingTypeIds)) {
            return $summary;
        }

        $attackingTypes = Type::whereNotIn(
            'name',
            ['shadow', 'unknown']
        )
            ->orderBy('name')
            ->get();

        foreach ($attackingTypes as $attackingType) {
            $multiplier = $this->calculate(
                (int) $attackingType->id,
                $defendingTypeIds,
                $generationId
            );

            if ($multiplier === null) {
                continue;
            }

            $entry = [
                'type' => $attackingType,
                'multiplier' => $multiplier,
            ];

            if ($multiplier == 0.0) {
                $summary['immunities'][] = $entry;
            } elseif ($multiplier > 1.0) {
                $summary['weaknesses'][] = $entry;
            } elseif ($multiplier < 1.0) {
                $summary['resistances'][] = $entry;
            } else {
                $summary['normal'][] = $entry;
            }
        }

        return $summary;
    }
}