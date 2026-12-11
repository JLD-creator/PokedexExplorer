<?php

namespace App\Services;

use App\Models\PokemonSpecies;
use Illuminate\Database\Eloquent\Collection;

class EvolutionService
{
    public function getEvolutionTree(PokemonSpecies $species): array
    {
        $chainId = $species->evolution_chain_id;

        if (!$chainId) {
            return [];
        }

        $speciesList = PokemonSpecies::with([
            'pokemon' => function ($query) {
                $query->where('is_default', true)
                    ->select(
                        'id',
                        'species_id',
                        'name',
                        'slug',
                        'sprites',
                        'pokemon_order'
                    )
                    ->orderBy('pokemon_order');
            },
        ])
            ->where('evolution_chain_id', $chainId)
            ->get();

        $nodes = $speciesList->keyBy('id');
        $children = [];

        foreach ($speciesList as $item) {
            if ($item->evolves_from_species_id !== null) {
                $children[$item->evolves_from_species_id][] = $item->id;
            }
        }

        $roots = $speciesList->filter(
            fn ($item) => $item->evolves_from_species_id === null
        );

        return $roots->map(
            fn ($root) => $this->buildNode(
                $root,
                $nodes,
                $children
            )
        )->values()->all();
    }

    private function buildNode(
        PokemonSpecies $species,
        Collection $nodes,
        array $children
    ): array {
        $childNodes = [];

        foreach ($children[$species->id] ?? [] as $childId) {
            $child = $nodes->get($childId);

            if ($child) {
                $childNodes[] = $this->buildNode(
                    $child,
                    $nodes,
                    $children
                );
            }
        }

        return [
            'species' => $species,
            'pokemon' => $species->pokemon->first(),
            'evolution_details' => $species->evolution_details ?? [],
            'children' => $childNodes,
        ];
    }
}
