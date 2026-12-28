<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Pokemon;
use App\Models\Type;
use App\Services\TypeEffectivenessService;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index(
        Request $request,
        TypeEffectivenessService $effectivenessService
    ) {
        $validated = $request->validate([
            'generation' => ['nullable', 'integer', 'exists:generations,id'],
            'attacker' => ['nullable', 'integer', 'exists:pokemon,id'],
            'move_type' => ['nullable', 'integer', 'exists:types,id'],
            'defender' => ['nullable', 'integer', 'exists:pokemon,id'],
        ]);

        $generations = Generation::orderBy('pokeapi_id')->get();

        $types = Type::whereNotIn('name', ['shadow', 'unknown'])
            ->orderBy('name')
            ->get();

        $pokemonList = Pokemon::with('types:id,name')
            ->orderBy('pokemon_order')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'sprites',
                'pokemon_order',
            ]);

        $selectedGeneration = $validated['generation']
            ?? Generation::where('pokeapi_id', 9)->value('id');

        $selectedAttackerId = $validated['attacker'] ?? null;
        $selectedDefenderId = $validated['defender'] ?? null;
        $selectedMove = $validated['move_type'] ?? null;

        $selectedAttacker = $pokemonList->firstWhere(
            'id',
            $selectedAttackerId
        );

        $selectedDefender = $pokemonList->firstWhere(
            'id',
            $selectedDefenderId
        );

        $result = null;
        $stab = null;
        $finalMultiplier = null;
        $defensiveSummary = null;

        // Calcular el resumen defensivo del Pokémon seleccionado.
        if ($selectedDefender && $selectedGeneration) {
            $defendingTypes = $selectedDefender->types
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (!empty($defendingTypes)) {
                $defensiveSummary = $effectivenessService->defensiveSummary(
                    $defendingTypes,
                    (int) $selectedGeneration
                );
            }
        }

        $hasResult = $selectedAttacker
            && $selectedDefender
            && $selectedMove
            && $selectedGeneration;

        if ($hasResult) {
            $attackingTypes = $selectedAttacker->types
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $defendingTypes = $selectedDefender->types
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (!empty($attackingTypes) && !empty($defendingTypes)) {
                $result = $effectivenessService->calculate(
                    (int) $selectedMove,
                    $defendingTypes,
                    (int) $selectedGeneration
                );

                if ($result !== null) {
                    $stab = in_array(
                        (int) $selectedMove,
                        $attackingTypes
                    ) ? 1.5 : 1.0;

                    $finalMultiplier = $result * $stab;
                }
            }
        }

        return view('types.calculator', compact(
            'generations',
            'types',
            'pokemonList',
            'selectedGeneration',
            'selectedAttacker',
            'selectedDefender',
            'selectedMove',
            'result',
            'stab',
            'finalMultiplier',
            'hasResult',
            'defensiveSummary'
        ));
    }

    public function show(Request $request, Type $type)
    {
        $validated = $request->validate([
            'generation' => [
                'nullable',
                'integer',
                'exists:generations,id',
            ],
        ]);

        $generations = Generation::orderBy('pokeapi_id')->get();

        $selectedGeneration = $validated['generation']
            ?? Generation::where('pokeapi_id', 9)->value('id');

        $offensive = $type->attackingEffectiveness()
            ->with('defendingType:id,name,slug')
            ->where('generation_id', $selectedGeneration)
            ->get()
            ->sortBy(fn ($item) => $item->defendingType->name)
            ->groupBy(fn ($item) => (float) $item->multiplier);

        $defensive = $type->defendingEffectiveness()
            ->with('attackingType:id,name,slug')
            ->where('generation_id', $selectedGeneration)
            ->get()
            ->sortBy(fn ($item) => $item->attackingType->name)
            ->groupBy(fn ($item) => (float) $item->multiplier);

        return view('types.show', compact(
            'type',
            'generations',
            'selectedGeneration',
            'offensive',
            'defensive'
        ));
    }
}