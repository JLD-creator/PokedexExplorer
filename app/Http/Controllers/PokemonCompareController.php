<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Pokemon;
use App\Services\TypeEffectivenessService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PokemonCompareController extends Controller
{
    public function index(
        Request $request,
        TypeEffectivenessService $effectivenessService
    ) {
        $filters = $request->validate([
            'pokemon_1' => ['nullable', 'integer', 'different:pokemon_2', 'exists:pokemon,id'],
            'pokemon_2' => ['nullable', 'integer', 'exists:pokemon,id'],
            'generation' => ['nullable', 'integer', 'exists:generations,id'],
        ]);

        $generations = Generation::orderBy('pokeapi_id')->get();

        $pokemons = Pokemon::query()
            ->where('is_default', true)
            ->orderBy('pokemon_order')
            ->get(['id', 'name', 'slug', 'pokeapi_id']);

        $pokemon1 = null;
        $pokemon2 = null;
        $comparison = null;

        if (!empty($filters['pokemon_1']) && !empty($filters['pokemon_2'])) {
            $generationId = $filters['generation']
                ?? Generation::orderByDesc('pokeapi_id')->value('id');

            if (!$generationId) {
                throw ValidationException::withMessages([
                    'generation' => 'No hay generaciones disponibles.',
                ]);
            }

            $pokemon1 = Pokemon::with([
                'types',
                'stats',
                'abilities.description',
            ])->findOrFail($filters['pokemon_1']);

            $pokemon2 = Pokemon::with([
                'types',
                'stats',
                'abilities.description',
            ])->findOrFail($filters['pokemon_2']);

            $typeIds1 = $pokemon1->types->pluck('id')->all();
            $typeIds2 = $pokemon2->types->pluck('id')->all();

            $comparison = [
                'generation' => $generationId,
                'defense1' => $effectivenessService->defensiveSummary(
                    $typeIds1,
                    (int) $generationId
                ),
                'defense2' => $effectivenessService->defensiveSummary(
                    $typeIds2,
                    (int) $generationId
                ),
                'stats1' => $this->formatStats($pokemon1),
                'stats2' => $this->formatStats($pokemon2),
            ];
        }

        return view('pokemon.compare', compact(
            'pokemons',
            'generations',
            'pokemon1',
            'pokemon2',
            'comparison'
        ));
    }

    private function formatStats(Pokemon $pokemon): array
    {
        $stats = [
            'hp' => 0,
            'attack' => 0,
            'defense' => 0,
            'special-attack' => 0,
            'special-defense' => 0,
            'speed' => 0,
        ];

        foreach ($pokemon->stats as $stat) {
            if (array_key_exists($stat->stat_name, $stats)) {
                $stats[$stat->stat_name] = (int) $stat->base_stat;
            }
        }

        $stats['total'] = array_sum($stats);

        return $stats;
    }
}