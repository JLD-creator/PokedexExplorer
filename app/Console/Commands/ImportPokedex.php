<?php

namespace App\Console\Commands;
use RuntimeException;
use App\Models\Type;
use App\Services\PokeApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\Generation;
use App\Models\PokemonSpecies;
use App\Models\Pokemon;
use App\Models\Ability;
use App\Models\Move;

class ImportPokedex extends Command
{
    protected $signature = 'pokedex:import
                        {--only= : Recurso que se quiere importar}
                        {--limit= : Limitar el número de registros}
                        {--offset=0 : Número de registros que se deben saltar}
                        {--dry-run : Simular sin guardar datos}';

    protected $description = 'Importa datos de PokéAPI a PostgreSQL';

    public function handle(PokeApiService $pokeApi): int
    {
        $this->newLine();
        $this->info('====================================');
        $this->info('       POKEDEX EXPLORER IMPORT       ');
        $this->info('====================================');

        $this->info('Base de datos: ' . config('database.default'));

        $resource = $this->option('only') ?: 'types';

       if (!in_array($resource, ['types', 'generations', 'species', 'pokemon','abilities','stats', 'pokemon-types', 'pokemon-abilities','moves','pokemon-moves'], true)) {
    $this->error(
        'Recurso no válido. Recursos disponibles: types, generations.'
    );

    return self::FAILURE;
}

        $limit = $this->option('limit');

        if ($limit !== null) {
            if (!ctype_digit((string) $limit) || (int) $limit < 1) {
                $this->error('El límite debe ser un número entero mayor que cero.');

                return self::FAILURE;
            }

            $limit = (int) $limit;
        }

        
try {
   return match ($resource) {
    'types' => $this->importTypes($pokeApi, $limit),
    'generations' => $this->importGenerations($pokeApi, $limit),
    'species' => $this->importSpecies($pokeApi, $limit),
    'pokemon' => $this->importPokemon($pokeApi, $limit),
    'abilities' => $this->importAbilities($pokeApi, $limit),
    'stats' => $this->importStats($pokeApi, $limit),
    'pokemon-types' => $this->importPokemonTypes($pokeApi, $limit),
    'pokemon-abilities' => $this->importPokemonAbilities($pokeApi, $limit),
    'moves' => $this->importMoves($pokeApi, $limit),
    'pokemon-moves' => $this->importPokemonMoves($pokeApi, $limit),
};
} catch (Throwable $exception) {
    Log::error('Error importando datos de PokéAPI', [
        'resource' => $resource,
        'message' => $exception->getMessage(),
    ]);

    $this->newLine();
    $this->error('La importación ha fallado.');
    $this->line($exception->getMessage());

    return self::FAILURE;
}

    }

    /**
     * Importa los tipos disponibles en PokéAPI.
     */
    private function importTypes(
        PokeApiService $pokeApi,
        ?int $limit
    ): int {
        $dryRun = (bool) $this->option('dry-run');

        $this->newLine();
        $this->info('Iniciando importación de tipos...');

        if ($dryRun) {
            $this->warn('Modo simulación: no se guardarán cambios.');
        }

        $rows = [];
        $processed = 0;

        foreach ($pokeApi->paginate('type', 100) as $item) {
            if ($limit !== null && $processed >= $limit) {
                break;
            }

            $name = $item['name'] ?? null;
            $url = $item['url'] ?? null;

            if (!$name || !$url) {
                continue;
            }

            // Estos recursos no son tipos de combate normales.
            if (in_array($name, ['shadow', 'unknown'], true)) {
                continue;
            }

            $id = (int) basename(rtrim($url, '/'));

            if ($id < 1) {
                continue;
            }

            $rows[] = [
                'pokeapi_id' => $id,
                'name' => $name,
                'slug' => Str::slug($name),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $processed++;
        }

        if ($dryRun) {
            $this->info("Simulación completada: {$processed} tipos encontrados.");
            return self::SUCCESS;
        }

        if (empty($rows)) {
            $this->warn('No se han encontrado tipos para importar.');
            return self::SUCCESS;
        }

        DB::transaction(function () use ($rows) {
            Type::upsert(
                $rows,
                ['pokeapi_id'],
                ['name', 'slug', 'updated_at']
            );
        });

        $this->newLine();
        $this->info("Importación completada: {$processed} tipos procesados.");

        $this->table(
            ['ID PokéAPI', 'Nombre', 'Slug'],
            array_map(
                fn ($row) => [
                    $row['pokeapi_id'],
                    $row['name'],
                    $row['slug'],
                ],
                $rows
            )
        );

       
        return self::SUCCESS;
    }

    /**
     * Importa las generaciones disponibles en PokéAPI.
     */
    private function importGenerations(
        PokeApiService $pokeApi,
        ?int $limit
    ): int {
        $dryRun = (bool) $this->option('dry-run');

        $this->newLine();
        $this->info('Iniciando importación de generaciones...');

        if ($dryRun) {
            $this->warn('Modo simulación: no se guardarán cambios.');
        }

        $rows = [];
        $processed = 0;

        foreach ($pokeApi->paginate('generation', 100) as $item) {
            if ($limit !== null && $processed >= $limit) {
                break;
            }

            $name = $item['name'] ?? null;
            $url = $item['url'] ?? null;

            if (!$name || !$url) {
                continue;
            }

            $id = (int) basename(rtrim($url, '/'));

            if ($id < 1) {
                continue;
            }

            $rows[] = [
                'pokeapi_id' => $id,
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $processed++;
        }

        if ($dryRun) {
            $this->info(
                "Simulación completada: {$processed} generaciones encontradas."
            );

            return self::SUCCESS;
        }

        if (empty($rows)) {
            $this->warn('No se han encontrado generaciones.');
            return self::SUCCESS;
        }

        DB::transaction(function () use ($rows) {
            Generation::upsert(
                $rows,
                ['pokeapi_id'],
                ['name', 'updated_at']
            );
        });

        $this->newLine();

        $this->info(
            "Importación completada: {$processed} generaciones procesadas."
        );

        $this->table(
            ['ID PokéAPI', 'Generación'],
            array_map(
                fn ($row) => [
                    $row['pokeapi_id'],
                    $row['name'],
                ],
                $rows
            )
        );

        $this->info('Las generaciones se han guardado en PostgreSQL.');

        return self::SUCCESS;
    }

/**
 * Importa las especies Pokémon disponibles en PokéAPI.
 */
private function importSpecies(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $dryRun = (bool) $this->option('dry-run');

    $this->newLine();
    $this->info('Iniciando importación de especies Pokémon...');

    if ($dryRun) {
        $this->warn('Modo simulación: no se guardarán cambios.');
    }

    $processed = 0;
    $parentReferences = [];

    foreach ($pokeApi->paginate('pokemon-species', 100) as $item) {
        if ($limit !== null && $processed >= $limit) {
            break;
        }

        $name = $item['name'] ?? null;

        if (!$name) {
            continue;
        }

        // Consultar los datos completos de la especie.
        $detail = $pokeApi->get('pokemon-species/' . $name);

        $generationApiId = isset($detail['generation']['url'])
            ? (int) basename(rtrim($detail['generation']['url'], '/'))
            : null;

        $parentName = $detail['evolves_from_species']['name'] ?? null;

        $generationId = $generationApiId
            ? Generation::where('pokeapi_id', $generationApiId)->value('id')
            : null;

        $row = [
            'pokeapi_id' => $detail['id'],
            'name' => $detail['name'],
            'generation_id' => $generationId,
            'evolves_from_species_id' => null,
            'is_baby' => $detail['is_baby'],
            'is_legendary' => $detail['is_legendary'],
            'is_mythical' => $detail['is_mythical'],
            'names' => json_encode($detail['names'] ?? []),
            'flavor_text_entries' => json_encode(
                $detail['flavor_text_entries'] ?? []
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (!$dryRun) {
            PokemonSpecies::upsert(
                [$row],
                ['pokeapi_id'],
                [
                    'name',
                    'generation_id',
                    'is_baby',
                    'is_legendary',
                    'is_mythical',
                    'names',
                    'flavor_text_entries',
                    'updated_at',
                ]
            );

            if ($parentName) {
                $parentReferences[$name] = $parentName;
            }
        }

        $processed++;

        $this->line("Procesada: {$name}");
    }

    if ($dryRun) {
        $this->info(
            "Simulación completada: {$processed} especies encontradas."
        );

        return self::SUCCESS;
    }

    // Resolver las relaciones evolutivas después de importar las especies.
    foreach ($parentReferences as $speciesName => $parentName) {
        $parentId = PokemonSpecies::where('name', $parentName)->value('id');

        if ($parentId) {
            PokemonSpecies::where('name', $speciesName)->update([
                'evolves_from_species_id' => $parentId,
            ]);
        }
    }

    $this->newLine();
    $this->info("Importación completada: {$processed} especies procesadas.");

    $this->info('Las especies se han guardado en PostgreSQL.');

    return self::SUCCESS;
}

/**
 * Importa los Pokémon individuales y sus formas.
 */
private function importPokemon(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $dryRun = (bool) $this->option('dry-run');

    $this->newLine();
    $this->info('Iniciando importación de Pokémon...');

    if ($dryRun) {
        $this->warn('Modo simulación: no se guardarán cambios.');
    }

    // Mapa de especies: ID de PokéAPI => datos locales.
    $speciesMap = PokemonSpecies::all([
        'id',
        'pokeapi_id',
        'generation_id',
    ])->keyBy('pokeapi_id');

   $rows = [];
$processed = 0;
$skipped = 0;
$offset = (int) $this->option('offset');

foreach ($pokeApi->paginate('pokemon', 100) as $item) {
    if ($skipped < $offset) {
        $skipped++;
        continue;
    }
        if ($limit !== null && $processed >= $limit) {
            break;
        }

       $name = $item['name'] ?? null;
$url = $item['url'] ?? null;

if (!$name || !$url) {
    continue;
}

$pokemonApiId = (int) basename(rtrim($url, '/'));

if ($pokemonApiId < 1) {
    continue;
}

$detail = $pokeApi->get('pokemon/' . $pokemonApiId);

if (!isset($detail['id'])) {
    $this->error("Respuesta sin ID para el Pokémon: {$name}");
    $this->line(json_encode($detail, JSON_PRETTY_PRINT));

    return self::FAILURE;
}

$speciesUrl = $detail['species']['url'] ?? null;

        $speciesApiId = $speciesUrl
            ? (int) basename(rtrim($speciesUrl, '/'))
            : null;

        $species = $speciesApiId
            ? $speciesMap->get($speciesApiId)
            : null;

        $rows[] = [
            'pokeapi_id' => $detail['id'],
            'name' => $detail['name'],
            'slug' => Str::slug($detail['name']),
            'species_id' => $species?->id,
            'generation_id' => $species?->generation_id,
            'form_name' => ($detail['is_default'] ?? true)
                ? null
                : $detail['name'],
            'is_default' => $detail['is_default'] ?? true,
            'height' => $detail['height'] ?? null,
            'weight' => $detail['weight'] ?? null,
            'base_experience' => $detail['base_experience'] ?? null,
            'pokemon_order' => $detail['order'] ?? null,
            'sprites' => json_encode($detail['sprites'] ?? []),
            'cries' => json_encode($detail['cries'] ?? []),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $processed++;

        if ($processed % 25 === 0) {
            $this->line("Procesados: {$processed} Pokémon...");
        }
    }

    if ($dryRun) {
        $this->info(
            "Simulación completada: {$processed} Pokémon encontrados."
        );

        return self::SUCCESS;
    }

    if (empty($rows)) {
        $this->warn('No se han encontrado Pokémon.');
        return self::SUCCESS;
    }

    // Guardar en bloques para evitar consultas demasiado grandes.
    foreach (array_chunk($rows, 100) as $chunk) {
        Pokemon::upsert(
            $chunk,
            ['pokeapi_id'],
            [
                'name',
                'slug',
                'species_id',
                'generation_id',
                'form_name',
                'is_default',
                'height',
                'weight',
                'base_experience',
                'pokemon_order',
                'sprites',
                'cries',
                'updated_at',
            ]
        );
    }

    $this->newLine();
    $this->info(
        "Importación completada: {$processed} Pokémon procesados."
    );

    $this->info('Los Pokémon se han guardado en PostgreSQL.');

    return self::SUCCESS;
}
private function importAbilities(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $rows = [];
    $count = 0;

    $this->info('Importando habilidades desde PokéAPI...');

    foreach ($pokeApi->paginate('ability', 100) as $item) {
        if ($limit !== null && $count >= $limit) {
            break;
        }

        $name = $item['name'];
        $detail = $pokeApi->get("ability/{$name}");

        preg_match('/\/(\d+)\/?$/', $item['url'], $matches);
        $pokeApiId = (int) ($matches[1] ?? 0);

        if ($pokeApiId === 0) {
            continue;
        }

        $rows[] = [
            'pokeapi_id' => $pokeApiId,
            'name' => $name,
            'effect_entries' => json_encode(
                $detail['effect_entries'] ?? [],
                JSON_UNESCAPED_UNICODE
            ),
            'names' => json_encode(
                $detail['names'] ?? [],
                JSON_UNESCAPED_UNICODE
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $count++;
    }

    if ($this->option('dry-run')) {
        $this->info("Simulación completada: {$count} habilidades.");
        return self::SUCCESS;
    }

    foreach (array_chunk($rows, 100) as $chunk) {
        Ability::upsert(
            $chunk,
            ['pokeapi_id'],
            ['name', 'effect_entries', 'names', 'updated_at']
        );
    }

    $this->info("Habilidades importadas: {$count}");

    return self::SUCCESS;
}
private function importStats(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $count = 0;
    $processed = 0;

    $this->info('Importando estadísticas de Pokémon...');

    Pokemon::query()
        ->orderBy('id')
        ->chunkById(50, function ($pokemons) use (
            $pokeApi,
            $limit,
            &$count,
            &$processed
        ) {
            $rows = [];

            foreach ($pokemons as $pokemon) {
                if ($limit !== null && $processed >= $limit) {
                    break;
                }

                $detail = $pokeApi->get(
                    "pokemon/{$pokemon->name}"
                );

                foreach ($detail['stats'] ?? [] as $stat) {
                    $rows[] = [
                        'pokemon_id' => $pokemon->id,
                        'stat_name' => $stat['stat']['name'],
                        'base_stat' => $stat['base_stat'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $count++;
                }

                $processed++;
            }

            if (!$this->option('dry-run') && !empty($rows)) {
                DB::table('pokemon_stats')->upsert(
                    $rows,
                    ['pokemon_id', 'stat_name'],
                    ['base_stat', 'updated_at']
                );
            }

            $this->line(
                "Pokémon procesados: {$processed}"
            );

            if ($limit !== null && $processed >= $limit) {
                return false;
            }
        });

    if ($this->option('dry-run')) {
        $this->info(
            "Simulación completada: {$processed} Pokémon y {$count} estadísticas."
        );
    } else {
        $this->info(
            "Importación completada: {$processed} Pokémon y {$count} estadísticas."
        );
    }

    return self::SUCCESS;
}

private function importPokemonTypes(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $processed = 0;
    $relationCount = 0;

    // Obtener los tipos que ya existen en nuestra base de datos.
    $typeIds = Type::pluck('id', 'name')->all();

    $this->info('Importando relaciones de tipos Pokémon...');

    Pokemon::query()
        ->orderBy('id')
        ->chunkById(50, function ($pokemons) use (
            $pokeApi,
            $limit,
            &$processed,
            &$relationCount,
            $typeIds
        ) {
            $rows = [];

            foreach ($pokemons as $pokemon) {
                if ($limit !== null && $processed >= $limit) {
                    break;
                }

                $detail = $pokeApi->get("pokemon/{$pokemon->name}");

                foreach ($detail['types'] ?? [] as $typeData) {
                    $typeName = $typeData['type']['name'];
                    $typeId = $typeIds[$typeName] ?? null;

                    if ($typeId === null) {
                        throw new RuntimeException(
                            "No se encontró el tipo {$typeName} para {$pokemon->name}."
                        );
                    }

                    $rows[] = [
                        'pokemon_id' => $pokemon->id,
                        'type_id' => $typeId,
                        'slot' => $typeData['slot'],
                    ];

                    $relationCount++;
                }

                $processed++;
            }

            if (!$this->option('dry-run') && !empty($rows)) {
                DB::table('pokemon_types')->upsert(
                    $rows,
                    ['pokemon_id', 'slot'],
                    ['type_id']
                );
            }

            $this->line("Pokémon procesados: {$processed}");

            if ($limit !== null && $processed >= $limit) {
                return false;
            }
        });

    if ($this->option('dry-run')) {
        $this->info(
            "Simulación completada: {$processed} Pokémon y {$relationCount} relaciones de tipos."
        );
    } else {
        $this->info(
            "Importación completada: {$processed} Pokémon y {$relationCount} relaciones de tipos."
        );
    }

    return self::SUCCESS;
}

private function importPokemonAbilities(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $processed = 0;
    $relationCount = 0;

    // Obtener las habilidades existentes en nuestra base de datos.
    $abilityIds = Ability::pluck('id', 'name')->all();

    $this->info('Importando habilidades de los Pokémon...');

    Pokemon::query()
        ->orderBy('id')
        ->chunkById(50, function ($pokemons) use (
            $pokeApi,
            $limit,
            &$processed,
            &$relationCount,
            $abilityIds
        ) {
            $rows = [];

            foreach ($pokemons as $pokemon) {
                if ($limit !== null && $processed >= $limit) {
                    break;
                }

                $detail = $pokeApi->get("pokemon/{$pokemon->name}");

                foreach ($detail['abilities'] ?? [] as $abilityData) {
                    $abilityName = $abilityData['ability']['name'];
                    $abilityId = $abilityIds[$abilityName] ?? null;

                    if ($abilityId === null) {
                        throw new RuntimeException(
                            "No se encontró la habilidad {$abilityName} para {$pokemon->name}."
                        );
                    }

                    $rows[] = [
                        'pokemon_id' => $pokemon->id,
                        'ability_id' => $abilityId,
                        'slot' => $abilityData['slot'],
                        'is_hidden' => $abilityData['is_hidden'],
                    ];

                    $relationCount++;
                }

                $processed++;
            }

            if (!$this->option('dry-run') && !empty($rows)) {
                DB::table('pokemon_abilities')->upsert(
                    $rows,
                    ['pokemon_id', 'slot'],
                    ['ability_id', 'is_hidden']
                );
            }

            $this->line("Pokémon procesados: {$processed}");

            if ($limit !== null && $processed >= $limit) {
                return false;
            }
        });

    if ($this->option('dry-run')) {
        $this->info(
            "Simulación completada: {$processed} Pokémon y {$relationCount} relaciones de habilidades."
        );
    } else {
        $this->info(
            "Importación completada: {$processed} Pokémon y {$relationCount} relaciones de habilidades."
        );
    }

    return self::SUCCESS;
}

private function importMoves(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $processed = 0;
    $rows = [];

    $this->info('Importando catálogo de movimientos...');

    foreach ($pokeApi->paginate('move', 100) as $moveData) {
        if ($limit !== null && $processed >= $limit) {
            break;
        }

        $move = $pokeApi->get("move/{$moveData['name']}");

        $typeName = $move['type']['name'] ?? null;

        $typeId = $typeName
            ? Type::where('name', $typeName)->value('id')
            : null;

        $rows[] = [
            'pokeapi_id' => $move['id'],
            'name' => $move['name'],
            'type_id' => $typeId,
            'damage_class' => $move['damage_class']['name'] ?? null,
            'target' => $move['target']['name'] ?? null,
            'power' => $move['power'],
            'pp' => $move['pp'],
            'accuracy' => $move['accuracy'],
            'priority' => $move['priority'],
            'effect_entries' => json_encode(
                $move['effect_entries'] ?? [],
                JSON_UNESCAPED_UNICODE
            ),
            'names' => json_encode(
                $move['names'] ?? [],
                JSON_UNESCAPED_UNICODE
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $processed++;

        if (count($rows) >= 100) {
            if (!$this->option('dry-run')) {
                Move::upsert(
                    $rows,
                    ['pokeapi_id'],
                    [
                        'name',
                        'type_id',
                        'damage_class',
                        'target',
                        'power',
                        'pp',
                        'accuracy',
                        'priority',
                        'effect_entries',
                        'names',
                        'updated_at',
                    ]
                );
            }

            $rows = [];
            $this->line("Movimientos procesados: {$processed}");
        }
    }

    if (!$this->option('dry-run') && !empty($rows)) {
        Move::upsert(
            $rows,
            ['pokeapi_id'],
            [
                'name',
                'type_id',
                'damage_class',
                'target',
                'power',
                'pp',
                'accuracy',
                'priority',
                'effect_entries',
                'names',
                'updated_at',
            ]
        );
    }

    $this->info(
        ($this->option('dry-run') ? 'Simulación' : 'Importación')
        . " completada: {$processed} movimientos procesados."
    );

    return self::SUCCESS;
}



private function importPokemonMoves(
    PokeApiService $pokeApi,
    ?int $limit
): int {
    $processed = 0;
    $relationCount = 0;

    $moveIds = Move::pluck('id', 'name')->all();

    $this->info('Importando movimientos de cada Pokémon...');

    Pokemon::query()
        ->orderBy('id')
        ->chunkById(5, function ($pokemons) use (
            $pokeApi,
            $limit,
            &$processed,
            &$relationCount,
            $moveIds
        ) {
            $rows = [];

            foreach ($pokemons as $pokemon) {
                if ($limit !== null && $processed >= $limit) {
                    break;
                }

                $detail = $pokeApi->get("pokemon/{$pokemon->name}");

                foreach ($detail['moves'] ?? [] as $moveData) {
                    $moveName = $moveData['move']['name'];
                    $moveId = $moveIds[$moveName] ?? null;

                    if ($moveId === null) {
                        throw new RuntimeException(
                            "No se encontró el movimiento {$moveName} para {$pokemon->name}."
                        );
                    }

                    foreach ($moveData['version_group_details'] ?? [] as $versionData) {
                        $learnMethod = $versionData['move_learn_method']['name'];
                        $versionGroup = $versionData['version_group']['name'];

                        $row = [
                            'pokemon_id' => $pokemon->id,
                            'move_id' => $moveId,
                            'learn_method' => $learnMethod,
                            'level_learned_at' => $versionData['level_learned_at'],
                            'version_group' => $versionGroup,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        // Evitar duplicados dentro del mismo lote.
                        $key = implode('|', [
                            $pokemon->id,
                            $moveId,
                            $learnMethod,
                            $versionGroup,
                        ]);

                        $rows[$key] = $row;
                    }
                }

                $processed++;
            }

            // Convertir las filas indexadas en un array normal.
            $rows = array_values($rows);

            $relationCount += count($rows);

            if (!$this->option('dry-run') && !empty($rows)) {
    // Dividir las relaciones en lotes pequeños para controlar la memoria.
    foreach (array_chunk($rows, 500) as $batch) {
        DB::table('pokemon_moves')->upsert(
            $batch,
            [
                'pokemon_id',
                'move_id',
                'learn_method',
                'version_group',
            ],
            [
                'level_learned_at',
                'updated_at',
            ]
        );
    }
}

            $this->line("Pokémon procesados: {$processed}");

            if ($limit !== null && $processed >= $limit) {
                return false;
            }
        });

    $this->info(
        ($this->option('dry-run') ? 'Simulación' : 'Importación')
        . " completada: {$processed} Pokémon y {$relationCount} relaciones de movimientos."
    );

    return self::SUCCESS;
}


}

    

