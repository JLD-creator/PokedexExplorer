<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CollectionController extends Controller
{
    /**
     * Mostrar las colecciones del usuario autenticado.
     */
    public function index(Request $request): View
    {
        $collections = $request->user()
            ->collections()
            ->withCount('pokemons')
            ->latest()
            ->paginate(12);

        return view('collections.index', compact('collections'));
    }
    public function publicIndex(): View
{
    $collections = Collection::query()
        ->where('is_public', true)
        ->where('is_hidden', false)
        ->with('user')
        ->withCount('pokemons')
        ->latest()
        ->paginate(12);

    return view('collections.public', compact('collections'));
}

    /**
     * Mostrar el formulario de creación.
     */
    public function create(): View
    {
        return view('collections.create');
    }

    /**
     * Guardar una nueva colección.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_public' => ['required', 'boolean'],
        ]);

        $request->user()->collections()->create($validated);

        return redirect()
            ->route('collections.index')
            ->with('success', 'Colección creada correctamente.');
    }

 /**
 * Mostrar una colección propia o pública.
 */
public function show(Request $request, Collection $collection): View
{
    $isOwner = $collection->user_id === $request->user()?->id;

    $isVisible = $collection->is_public && !$collection->is_hidden;

    abort_unless($isOwner || $isVisible, 404);

    $collection->load('user', 'pokemons.types');

    return view('collections.show', compact('collection'));
}
    /**
     * Mostrar el formulario de edición.
     */
    public function edit(Request $request, Collection $collection): View
    {
        abort_unless($collection->user_id === $request->user()->id, 404);

        return view('collections.edit', compact('collection'));
    }

    /**
     * Actualizar una colección.
     */
    public function update(Request $request, Collection $collection): RedirectResponse
    {
        abort_unless($collection->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_public' => ['required', 'boolean'],
        ]);

        $collection->update($validated);

        return redirect()
            ->route('collections.show', $collection)
            ->with('success', 'Colección actualizada correctamente.');
    }

    /**
     * Eliminar una colección.
     */
    public function destroy(Request $request, Collection $collection): RedirectResponse
    {
        abort_unless($collection->user_id === $request->user()->id, 404);

        $collection->delete();

        return redirect()
            ->route('collections.index')
            ->with('success', 'Colección eliminada correctamente.');
    }
    public function addPokemon(Request $request, Collection $collection): RedirectResponse
{
    abort_unless($collection->user_id === $request->user()->id, 404);

    $validated = $request->validate([
        'pokemon_id' => ['required', 'integer', 'exists:pokemon,id'],
    ]);

    $collection->pokemons()->syncWithoutDetaching([
        $validated['pokemon_id'],
    ]);

    return back()->with('success', 'Pokémon añadido a la colección.');
}

public function removePokemon(
    Request $request,
    Collection $collection,
    \App\Models\Pokemon $pokemon
): RedirectResponse {
    abort_unless($collection->user_id === $request->user()->id, 404);

    $collection->pokemons()->detach($pokemon->id);

    return back()->with('success', 'Pokémon eliminado de la colección.');
}
}