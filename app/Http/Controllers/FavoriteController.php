<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FavoriteController extends Controller
{
    /**
     * Mostrar los Pokémon favoritos del usuario.
     */
    public function index(Request $request): View
    {
        $pokemons = $request->user()
            ->favorites()
            ->with(['types', 'generation'])
            ->orderBy('id')
            ->paginate(24);

        return view('favorites.index', compact('pokemons'));
    }

    /**
     * Añadir un Pokémon a favoritos.
     */
    public function store(Request $request, Pokemon $pokemon): RedirectResponse
    {
        $request->user()
            ->favorites()
            ->syncWithoutDetaching([$pokemon->id]);

        return back()->with('success', 'Pokémon añadido a favoritos.');
    }

    /**
     * Eliminar un Pokémon de favoritos.
     */
    public function destroy(Request $request, Pokemon $pokemon): RedirectResponse
    {
        $request->user()
            ->favorites()
            ->detach($pokemon->id);

        return back()->with('success', 'Pokémon eliminado de favoritos.');
    }
}
