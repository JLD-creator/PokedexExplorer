<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Pokemon;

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
 * Mostrar un equipo y sus Pokémon.
 */
public function show(Request $request, Team $team): View
{
    abort_unless($team->user_id === $request->user()->id, 404);

    $team->load('pokemons.types');

    $availablePokemons = Pokemon::query()
        ->orderBy('name')
        ->get(['id', 'name']);

    return view('teams.show', compact('team', 'availablePokemons'));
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
        return back()->with('error', 'Un equipo no puede tener más de 6 Pokémon.');
    }

    if ($team->pokemons()->whereKey($validated['pokemon_id'])->exists()) {
        return back()->with('error', 'Este Pokémon ya está en el equipo.');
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
    \App\Models\Pokemon $pokemon
): RedirectResponse {
    abort_unless($team->user_id === $request->user()->id, 404);

    $team->pokemons()->detach($pokemon->id);

    return back()->with('success', 'Pokémon eliminado del equipo.');
}
}
