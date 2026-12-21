<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Generation;
use App\Models\Pokemon;
use App\Models\PokemonSpecies;
use App\Services\AdminActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PokemonController extends Controller
{
    public function index(Request $request)
    {
        $query = Pokemon::with(['generation', 'species'])
            ->orderBy('pokeapi_id');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('pokeapi_id', 'like', "%{$search}%");
            });
        }

        $pokemon = $query->paginate(20)->withQueryString();

        return view('admin.pokemon.index', compact('pokemon'));
    }

    public function edit(Pokemon $pokemon)
    {
        $generations = Generation::orderBy('id')->get();
        $species = PokemonSpecies::orderBy('name')->get();

        return view('admin.pokemon.edit', compact(
            'pokemon',
            'generations',
            'species'
        ));
    }

    public function update(
        Request $request,
        Pokemon $pokemon,
        AdminActivityLogger $activityLogger
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pokemon', 'name')->ignore($pokemon->id),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pokemon', 'slug')->ignore($pokemon->id),
            ],
            'generation_id' => [
                'nullable',
                'exists:generations,id',
            ],
            'species_id' => [
                'nullable',
                'exists:pokemon_species,id',
            ],
            'form_name' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $oldValues = [];

        foreach ($validated as $field => $newValue) {
            $oldValue = $pokemon->getAttribute($field);

            if ((string) ($oldValue ?? '') !== (string) ($newValue ?? '')) {
                $oldValues[$field] = $oldValue;
            }
        }

        if (!empty($oldValues)) {
            $pokemon->update($validated);

            $newValues = [];

            foreach (array_keys($oldValues) as $field) {
                $newValues[$field] = $pokemon->getAttribute($field);
            }

            $activityLogger->log(
                actor: $request->user(),
                action: 'pokemon.updated',
                subjectType: Pokemon::class,
                subjectId: $pokemon->id,
                description: "Se modificaron los datos de {$pokemon->name}.",
                oldValues: $oldValues,
                newValues: $newValues
            );
        }

        return redirect()
            ->route('admin.pokemon.index')
            ->with('success', 'Pokémon actualizado correctamente.');
    }
}