<?php

namespace App\Console\Commands;

use App\Services\PokeApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ImportEvolutions extends Command
{
    protected $signature = 'pokedex:import-evolutions
                            {--limit= : Limitar el número de cadenas}
                            {--dry-run : Simular sin guardar datos}';

    protected $description = 'Importa las cadenas y condiciones evolutivas desde PokéAPI';

    public function handle(PokeApiService $pokeApi): int
    {
        $limit = $this->option('limit');
        $dryRun = (bool) $this->option('dry-run');

        $processedChains = 0;

        $stats = [
            'species_found' => 0,
            'species_updated' => 0,
            'species_missing' => 0,
        ];

        $this->info('Iniciando importación de evoluciones...');

        if ($dryRun) {
            $this->warn('Modo simulación: no se guardarán cambios.');
        }

        try {
            foreach ($pokeApi->paginate('evolution-chain', 100) as $chain) {

                if ($limit !== null && $processedChains >= (int) $limit) {
                    break;
                }

                $chainId = $this->extractId($chain['url'] ?? '');

                if (!$chainId) {
                    continue;
                }

                $data = $pokeApi->get("evolution-chain/{$chainId}");

                if (!empty($data['chain'])) {
                    $this->saveNode(
                        $data['chain'],
                        (int) $chainId,
                        $dryRun,
                        $stats
                    );
                }

                $processedChains++;
            }

        } catch (\Throwable $exception) {
            $this->error('Error durante la importación: ' . $exception->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Importación de evoluciones finalizada.');
        $this->line("Cadenas procesadas: {$processedChains}");
        $this->line("Especies encontradas: {$stats['species_found']}");
        $this->line("Especies actualizadas: {$stats['species_updated']}");
        $this->line("Especies no encontradas: {$stats['species_missing']}");

        return self::SUCCESS;
    }

    private function saveNode(
        array $node,
        int $chainId,
        bool $dryRun,
        array &$stats
    ): void {
        $speciesUrl = $node['species']['url'] ?? '';
        $speciesId = $this->extractId($speciesUrl);

        if ($speciesId) {
            $stats['species_found']++;

            if (!$dryRun) {
                $updated = DB::table('pokemon_species')
                    ->where('pokeapi_id', $speciesId)
                    ->update([
                        'evolution_chain_id' => $chainId,
                        'evolution_details' => json_encode(
                            $node['evolution_details'] ?? [],
                            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                        ),
                        'updated_at' => now(),
                    ]);

                if ($updated > 0) {
                    $stats['species_updated']++;
                } else {
                    $stats['species_missing']++;
                }
            }
        }

        foreach ($node['evolves_to'] ?? [] as $evolution) {
            $this->saveNode(
                $evolution,
                $chainId,
                $dryRun,
                $stats
            );
        }
    }

    private function extractId(string $url): ?int
    {
        if (preg_match('~/(\d+)/?$~', $url, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }
}
