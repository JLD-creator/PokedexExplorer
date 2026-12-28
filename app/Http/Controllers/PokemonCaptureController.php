<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Pokemon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PokemonCaptureController extends Controller
{
    /**
     * Mostrar la Pokédex personal.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $search = $request->input('search');
        $generationId = $request->input('generation');
        $status = $request->input('status', 'captured');

        $generations = Generation::orderBy('id')->get();

        $totalPokemon = Pokemon::where('is_default', true)->count();

        $totalCaptured = $user->captures()->count();

        $overallProgress = $totalPokemon > 0
            ? round(($totalCaptured / $totalPokemon) * 100, 1)
            : 0;

        $generationProgress = $generations->map(function ($generation) use ($user) {
            $total = Pokemon::where('is_default', true)
                ->where('generation_id', $generation->id)
                ->count();

            $captured = $user->captures()
                ->whereHas('pokemon', function ($query) use ($generation) {
                    $query->where('generation_id', $generation->id)
                        ->where('is_default', true);
                })
                ->count();

            return [
                'generation' => $generation,
                'total' => $total,
                'captured' => $captured,
                'percentage' => $total > 0
                    ? round(($captured / $total) * 100, 1)
                    : 0,
            ];
        });

        $capturesQuery = $user->captures()
            ->with(['pokemon.types', 'pokemon.generation']);

        if ($search) {
            $capturesQuery->whereHas('pokemon', function ($query) use ($search) {
                $query->where('name', 'ilike', '%' . $search . '%');
            });
        }

        if ($generationId) {
            $capturesQuery->whereHas('pokemon', function ($query) use ($generationId) {
                $query->where('generation_id', $generationId);
            });
        }

        if ($status === 'captured') {
            $captures = $capturesQuery
                ->latest('captured_at')
                ->paginate(24)
                ->withQueryString();
        } else {
            $capturedPokemonIds = $user->captures()
                ->pluck('pokemon_id');

            $pendingQuery = Pokemon::with(['types', 'generation'])
                ->where('is_default', true)
                ->whereNotIn('id', $capturedPokemonIds);

            if ($search) {
                $pendingQuery->where('name', 'ilike', '%' . $search . '%');
            }

            if ($generationId) {
                $pendingQuery->where('generation_id', $generationId);
            }

            $captures = $pendingQuery
                ->orderBy('pokeapi_id')
                ->paginate(24)
                ->withQueryString();
        }

        return view('captures.index', compact(
            'captures',
            'generations',
            'generationProgress',
            'totalPokemon',
            'totalCaptured',
            'overallProgress',
            'search',
            'generationId',
            'status'
        ));
    }

    /**
     * Registrar o actualizar un Pokémon capturado.
     */
    public function store(Request $request, Pokemon $pokemon)
    {
        $validated = $request->validate([
            'captured_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        Auth::user()->captures()->updateOrCreate(
            ['pokemon_id' => $pokemon->id],
            [
                'captured_at' => $validated['captured_at'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return back()->with('success', 'Pokémon registrado en tu Pokédex personal.');
    }

    /**
     * Eliminar un Pokémon de la Pokédex personal.
     */
    public function destroy(Pokemon $pokemon)
    {
        Auth::user()->captures()
            ->where('pokemon_id', $pokemon->id)
            ->delete();

        return back()->with('success', 'Pokémon eliminado de tu Pokédex personal.');
    }
}