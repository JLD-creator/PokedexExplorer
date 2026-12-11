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

        // Comprobar que existen todas las relaciones.
        if ($multipliers->count() !== count($defendingTypeIds)) {
            return null;
        }

        $total = 1.0;

        foreach ($defendingTypeIds as $defendingTypeId) {
            $total *= (float) $multipliers[$defendingTypeId];
        }

        return $total;
    }
}
