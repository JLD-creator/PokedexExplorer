<?php

namespace Database\Seeders;

use App\Models\Ability;
use Illuminate\Database\Seeder;

class AbilityDescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $descriptions = [
            'overgrow' => [
                'short_description' => 'Cuando los PS del Pokémon llegan a un tercio o menos de su máximo, sus movimientos de tipo Planta infligen un 50 % más de daño.',
                'detailed_description' => null,
            ],
            'blaze' => [
                'short_description' => 'Cuando los PS del Pokémon llegan a un tercio o menos de su máximo, sus movimientos de tipo Fuego infligen un 50 % más de daño.',
                'detailed_description' => null,
            ],
            'torrent' => [
                'short_description' => 'Cuando los PS del Pokémon llegan a un tercio o menos de su máximo, sus movimientos de tipo Agua infligen un 50 % más de daño.',
                'detailed_description' => null,
            ],
            'stench' => [
                'short_description' => 'Los movimientos que causan daño tienen un 10 % de probabilidad de hacer retroceder al objetivo con cada golpe, siempre que no provoquen retroceso por otro efecto secundario.',
                'detailed_description' => 'Fuera del combate, reduce a la mitad la probabilidad de encontrar Pokémon salvajes cuando el Pokémon que tiene esta habilidad ocupa el primer puesto del equipo.',
            ],
            'static' => [
                'short_description' => 'Cuando un Pokémon golpea por contacto al poseedor de esta habilidad, tiene un 30 % de probabilidad de quedar paralizado.',
                'detailed_description' => 'Esta habilidad puede paralizar incluso a Pokémon inmunes a los movimientos de tipo Eléctrico.',
            ],
        ];

        foreach ($descriptions as $name => $data) {
            $ability = Ability::where('name', $name)->first();

            if (!$ability) {
                continue;
            }

            $ability->description()->updateOrCreate(
                ['ability_id' => $ability->id],
                $data
            );
        }
    }
}
