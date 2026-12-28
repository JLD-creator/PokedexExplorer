<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Pokemon;
use App\Models\Team;
use App\Services\TypeEffectivenessService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Mostrar los equipos del usuario autenticado.
     */
    public function index(Request $request): View
    {
        $teams = $request->user()
            ->teams()
            ->withCount('pokemons')
            ->latest()
            ->paginate(12);

        return view('teams.index', compact('teams'));
    }

    /**
     * Mostrar el formulario de creación.
     */
    public function create(): View
    {
        return view('teams.create');
    }

    /**
     * Guardar un nuevo equipo.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->teams()->create($validated);

        return redirect()
            ->route('teams.index')
            ->with('success', 'Equipo creado correctamente.');
    }

    /**
     * Mostrar un equipo y su análisis estratégico.
     */
    public function show(
        Request $request,
        Team $team,
        TypeEffectivenessService $effectivenessService
    ): View {
        abort_unless($team->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'generation' => [
                'nullable',
                'integer',
                'exists:generations,id',
            ],
        ]);

        $generations = Generation::orderBy('pokeapi_id')->get();

        $selectedGeneration = $validated['generation']
            ?? Generation::where('pokeapi_id', 9)->value('id')
            ?? Generation::orderByDesc('pokeapi_id')->value('id');

        $team->load([
            'pokemons.types',
            'pokemons.stats',
        ]);

        $availablePokemons = Pokemon::query()
            ->where('is_default', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $analysis = null;

        if ($selectedGeneration && $team->pokemons->isNotEmpty()) {
            $analysis = $this->analyzeTeam(
                $team,
                (int) $selectedGeneration,
                $effectivenessService
            );
        }

        return view('teams.show', compact(
            'team',
            'availablePokemons',
            'generations',
            'selectedGeneration',
            'analysis'
        ));
    }

    /**
     * Calcular estadísticas y equilibrio estratégico del equipo.
     */
    private function analyzeTeam(
        Team $team,
        int $generationId,
        TypeEffectivenessService $effectivenessService
    ): array {
        $statNames = [
            'hp' => 'PS',
            'attack' => 'Ataque',
            'defense' => 'Defensa',
            'special-attack' => 'Ataque especial',
            'special-defense' => 'Defensa especial',
            'speed' => 'Velocidad',
        ];

        $stats = array_fill_keys(array_keys($statNames), 0);
        $typeDistribution = [];
        $defensiveCoverage = [];

        foreach ($team->pokemons as $pokemon) {
            foreach ($pokemon->stats as $stat) {
                if (array_key_exists($stat->stat_name, $stats)) {
                    $stats[$stat->stat_name] += (int) $stat->base_stat;
                }
            }

            foreach ($pokemon->types as $type) {
                $typeDistribution[$type->name] =
                    ($typeDistribution[$type->name] ?? 0) + 1;
            }

            $typeIds = $pokemon->types
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $summary = $effectivenessService->defensiveSummary(
                $typeIds,
                $generationId
            );

            foreach (
                ['weaknesses', 'resistances', 'immunities'] as $category
            ) {
                foreach ($summary[$category] as $entry) {
                    $typeName = $entry['type']->name;

                    if (!isset($defensiveCoverage[$typeName])) {
                        $defensiveCoverage[$typeName] = [
                            'type' => $entry['type'],
                            'weak' => 0,
                            'resistant' => 0,
                            'immune' => 0,
                        ];
                    }

                    $key = match ($category) {
                        'weaknesses' => 'weak',
                        'resistances' => 'resistant',
                        'immunities' => 'immune',
                    };

                    $defensiveCoverage[$typeName][$key]++;
                }
            }
        }

        $teamSize = $team->pokemons->count();

        $totalStats = array_sum($stats);

        $averages = [];

        foreach ($stats as $name => $total) {
            $averages[$name] = round($total / $teamSize, 1);
        }

        $statDetails = [];

        foreach ($statNames as $key => $label) {
            $statDetails[] = [
                'key' => $key,
                'label' => $label,
                'total' => $stats[$key],
                'average' => $averages[$key],
            ];
        }

        uasort(
            $defensiveCoverage,
            fn ($a, $b) => (
                ($b['weak'] * 2 + $b['resistant'] + $b['immune'])
                <=>
                ($a['weak'] * 2 + $a['resistant'] + $a['immune'])
            )
        );

       $sharedWeaknesses = [];

foreach ($defensiveCoverage as $coverage) {
    if ($coverage['weak'] >= 2) {
        $sharedWeaknesses[] = [
            'type' => $coverage['type'],
            'count' => $coverage['weak'],
        ];
    }
}

        $offensiveCoverage = [];

        foreach ($typeDistribution as $typeName => $count) {
            $offensiveCoverage[] = [
                'type' => $typeName,
                'count' => $count,
            ];
        }

        usort(
            $offensiveCoverage,
            fn ($a, $b) => $b['count'] <=> $a['count']
        );

        return [
            'team_size' => $teamSize,
            'total_stats' => $totalStats,
            'stats' => $statDetails,
            'type_distribution' => $offensiveCoverage,
            'defensive_coverage' => array_values($defensiveCoverage),
            'shared_weaknesses' => array_values($sharedWeaknesses),
        ];
    }

    /**
     * Mostrar el formulario de edición.
     */
    public function edit(Request $request, Team $team): View
    {
        abort_unless($team->user_id === $request->user()->id, 404);

        return view('teams.edit', compact('team'));
    }

    /**
     * Actualizar un equipo.
     */
    public function update(Request $request, Team $team): RedirectResponse
    {
        abort_unless($team->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $team->update($validated);

        return redirect()
            ->route('teams.show', $team)
            ->with('success', 'Equipo actualizado correctamente.');
    }

    /**
     * Eliminar un equipo.
     */
    public function destroy(Request $request, Team $team): RedirectResponse
    {
        abort_unless($team->user_id === $request->user()->id, 404);

        $team->delete();

        return redirect()
            ->route('teams.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }

    /**
     * Añadir un Pokémon al equipo.
     */
    public function addPokemon(
        Request $request,
        Team $team
    ): RedirectResponse {
        abort_unless($team->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'pokemon_id' => ['required', 'integer', 'exists:pokemon,id'],
        ]);

        $team->loadCount('pokemons');

        if ($team->pokemons_count >= 6) {
            return back()->with(
                'error',
                'Un equipo no puede tener más de 6 Pokémon.'
            );
        }

        if ($team->pokemons()->whereKey($validated['pokemon_id'])->exists()) {
            return back()->with(
                'error',
                'Este Pokémon ya está en el equipo.'
            );
        }

        $usedPositions = $team->pokemons()
            ->pluck('team_pokemon.position')
            ->all();

        $position = collect(range(1, 6))
            ->first(fn ($position) => !in_array($position, $usedPositions));

        $team->pokemons()->attach($validated['pokemon_id'], [
            'position' => $position,
        ]);

        return back()->with('success', 'Pokémon añadido al equipo.');
    }

    /**
     * Quitar un Pokémon del equipo.
     */
    public function removePokemon(
        Request $request,
        Team $team,
        Pokemon $pokemon
    ): RedirectResponse {
        abort_unless($team->user_id === $request->user()->id, 404);

        $team->pokemons()->detach($pokemon->id);

        return back()->with('success', 'Pokémon eliminado del equipo.');
    }
}