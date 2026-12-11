<?php

namespace App\Console\Commands;

use App\Models\Generation;
use App\Models\Type;
use App\Services\PokeApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportTypeEffectiveness extends Command
{
    protected $signature = 'pokedex:import-effectiveness';

    protected $description = 'Importa las relaciones de efectividad de tipos por generación';

    public function handle(PokeApiService $pokeApi): int
    {
        $types = Type::orderBy('pokeapi_id')->get();
        $generations = Generation::orderBy('pokeapi_id')->get();

        if ($types->isEmpty() || $generations->isEmpty()) {
            $this->error('No se encontraron tipos o generaciones en la base de datos.');
            return self::FAILURE;
        }

        $this->info('Consultando relaciones de tipos en PokéAPI...');

        $typeData = [];
        $typeIntroduction = [];

        foreach ($types as $type) {
            $data = $pokeApi->get('type/' . $type->pokeapi_id);

            $introduction = $this->resourceId(
                $data['generation']['url'] ?? null
            );

            if ($introduction === null) {
                $this->error("No se pudo identificar la generación del tipo {$type->name}.");
                return self::FAILURE;
            }

            $typeData[$type->id] = $data;
            $typeIntroduction[$type->id] = $introduction;

            $this->line("Tipo consultado: {$type->name}");
        }

        $rows = [];
        $timestamp = now();

        foreach ($types as $attackingType) {
            $data = $typeData[$attackingType->id];

            foreach ($generations as $generation) {

                // No existía todavía este tipo atacante.
                if ($generation->pokeapi_id < $typeIntroduction[$attackingType->id]) {
                    continue;
                }

                $relations = $this->relationsForGeneration(
                    $data,
                    $generation->pokeapi_id
                );

                foreach ($types as $defendingType) {

                    // No existía todavía este tipo defensor.
                    if ($generation->pokeapi_id < $typeIntroduction[$defendingType->id]) {
                        continue;
                    }

                    $multiplier = $this->getMultiplier(
                        $relations,
                        $defendingType->name
                    );

                    $rows[] = [
                        'generation_id' => $generation->id,
                        'attacking_type_id' => $attackingType->id,
                        'defending_type_id' => $defendingType->id,
                        'multiplier' => number_format($multiplier, 2, '.', ''),
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ];
                }
            }
        }

        $this->info('Guardando relaciones en PostgreSQL...');

        DB::transaction(function () use ($rows) {
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('type_effectivenesses')->upsert(
                    $chunk,
                    [
                        'generation_id',
                        'attacking_type_id',
                        'defending_type_id',
                    ],
                    [
                        'multiplier',
                        'updated_at',
                    ]
                );
            }
        });

        $this->newLine();
        $this->info('Importación de efectividad completada.');
        $this->info('Relaciones procesadas: ' . count($rows));
        $this->info(
            'Relaciones almacenadas: ' .
            DB::table('type_effectivenesses')->count()
        );

        return self::SUCCESS;
    }

    private function relationsForGeneration(
        array $typeData,
        int $generationId
    ): array {
        $pastRelations = collect(
            $typeData['past_damage_relations'] ?? []
        )
            ->filter(function ($past) use ($generationId) {
                $pastGeneration = $this->resourceId(
                    $past['generation']['url'] ?? null
                );

                return $pastGeneration !== null
                    && $pastGeneration >= $generationId;
            })
            ->sortBy(function ($past) {
                return $this->resourceId(
                    $past['generation']['url'] ?? null
                );
            })
            ->first();

        return $pastRelations['damage_relations']
            ?? $typeData['damage_relations'];
    }

    private function getMultiplier(
        array $relations,
        string $defendingType
    ): float {
        if ($this->containsType($relations, 'no_damage_to', $defendingType)) {
            return 0.00;
        }

        if ($this->containsType($relations, 'half_damage_to', $defendingType)) {
            return 0.50;
        }

        if ($this->containsType($relations, 'double_damage_to', $defendingType)) {
            return 2.00;
        }

        return 1.00;
    }

    private function containsType(
        array $relations,
        string $relation,
        string $typeName
    ): bool {
        foreach ($relations[$relation] ?? [] as $type) {
            if (($type['name'] ?? null) === $typeName) {
                return true;
            }
        }

        return false;
    }

    private function resourceId(?string $url): ?int
    {
        if (!$url || !preg_match('~/(\d+)/?$~', $url, $matches)) {
            return null;
        }

        return (int) $matches[1];
    }
}
