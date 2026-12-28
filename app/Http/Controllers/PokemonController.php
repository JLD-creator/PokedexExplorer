<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use App\Models\Type;
use App\Models\Generation;
use App\Services\EvolutionService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PokemonController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:80'],
            'type' => ['nullable', 'string', 'exists:types,slug'],
            'generation' => ['nullable', 'integer', 'exists:generations,id'],
        ]);

        $pokemons = Pokemon::query()
            ->with([
                'types:id,name,slug',
                'generation:id,name',
            ])
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where('name', 'ilike', "%{$search}%");
                }
            )
            ->when(
                $filters['type'] ?? null,
                function ($query, $type) {
                    $query->whereHas('types', function ($typeQuery) use ($type) {
                        $typeQuery->where('slug', $type);
                    });
                }
            )
            ->when(
                $filters['generation'] ?? null,
                function ($query, $generation) {
                    $query->where('generation_id', $generation);
                }
            )
            ->orderBy('pokemon_order')
            ->orderBy('id')
            ->paginate(24)
            ->withQueryString();

        $types = Type::orderBy('name')
            ->get(['id', 'name', 'slug']);

        $generations = Generation::orderBy('pokeapi_id')
            ->get(['id', 'name']);

        return view('pokemon.index', compact(
            'pokemons',
            'types',
            'generations'
        ));
    }

    public function show(
        Pokemon $pokemon,
        EvolutionService $evolutionService
    ) {
        $pokemon->load([
    'types',
    'generation',
    'species',
    'stats',
    'abilities.description',
]);
// Captura del usuario actual, si existe
$capture = auth()->user()
    ?->captures()
    ->where('pokemon_id', $pokemon->id)
    ->first();

        // Cadena evolutiva
        $evolutionTree = $pokemon->species
            ? $evolutionService->getEvolutionTree($pokemon->species)
            : [];
            // Descripción de la Pokédex en español
$description = collect($pokemon->species?->flavor_text_entries ?? [])
    ->firstWhere('language.name', 'es')['flavor_text'] ?? null;

// Limpiar saltos de línea y caracteres especiales
$description = $description
    ? preg_replace('/[\f\n\r]+/u', ' ', $description)
    : null;

        // Obtener movimientos
        $allMoves = $pokemon->moves()
            ->with('type')
            ->orderBy('moves.name')
            ->get();

        // Agrupar por método y eliminar duplicados
        $moves = $allMoves
            ->groupBy(fn ($move) => $move->pivot->learn_method)
            ->map(function ($methodMoves, $method) {

                $uniqueMoves = $methodMoves
                    ->groupBy('id')
                    ->map(function ($versions) {

                        $move = clone $versions->first();

                        $move->learned_levels = $versions
                            ->pluck('pivot.level_learned_at')
                            ->filter(fn ($level) => $level > 0)
                            ->unique()
                            ->sort()
                            ->values();

                        return $move;
                    })
                    ->sortBy('name')
                    ->values();

                // Paginación independiente para cada método
                $perPage = 25;

                $pageName = 'moves_' . str_replace('-', '_', $method) . '_page';

                $currentPage = LengthAwarePaginator::resolveCurrentPage($pageName);

                return new LengthAwarePaginator(
                    $uniqueMoves->forPage($currentPage, $perPage)->values(),
                    $uniqueMoves->count(),
                    $perPage,
                    $currentPage,
                    [
                        'path' => request()->url(),
                        'query' => request()->except($pageName),
                        'pageName' => $pageName,
                    ]
                );
            });

        // Nombres de los métodos de aprendizaje
        $moveMethodLabels = [
            'level-up' => 'Por nivel',
            'machine' => 'Por MT / MO',
            'tutor' => 'Por tutor',
            'egg' => 'Por huevo',
            'train' => 'Por entrenamiento',
            'stadium-surfing-pikachu' => 'Eventos especiales',
            'light-ball-egg' => 'Por huevo especial',
            'form-change' => 'Por cambio de forma',
        ];

        // Categorías de movimientos
        $moveCategoryLabels = [
            'physical' => 'Físico',
            'special' => 'Especial',
            'status' => 'Estado',
        ];

        return view('pokemon.show', compact(
            'pokemon',
            'description',
            'evolutionTree',
            'moves',
            'moveMethodLabels',
            'moveCategoryLabels',
            'capture'
        ));
    }
}
