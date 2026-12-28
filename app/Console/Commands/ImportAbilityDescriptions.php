<?php

namespace App\Console\Commands;

use App\Models\Ability;
use App\Models\AbilityDescription;
use App\Services\PokeApiService;
use Illuminate\Console\Command;
use Throwable;

class ImportAbilityDescriptions extends Command
{
    protected $signature = 'pokedex:import-ability-descriptions
                            {--limit= : Número máximo de habilidades}
                            {--dry-run : Simular la importación sin guardar cambios}';

    protected $description = 'Importa las descripciones de las habilidades Pokémon';

    public function handle(PokeApiService $pokeApi): int
    {
        $query = Ability::query()->orderBy('pokeapi_id');

        if ($this->option('limit')) {
            $query->limit((int) $this->option('limit'));
        }

        $abilities = $query->get();

        if ($abilities->isEmpty()) {
            $this->warn('No hay habilidades disponibles para importar.');

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->warn('Modo de prueba: no se guardarán cambios.');
        }

        $this->info("Habilidades que se procesarán: {$abilities->count()}");

        $imported = 0;
        $skipped = 0;
        $failed = 0;
        $languages = [
            'es' => 0,
            'es-419' => 0,
            'en' => 0,
        ];

        $bar = $this->output->createProgressBar($abilities->count());
        $bar->start();

        foreach ($abilities as $ability) {
            try {
                $data = $pokeApi->get("ability/{$ability->pokeapi_id}");

                $entries = $data['effect_entries'] ?? [];

                $description = null;
                $language = null;

                // Prioridad: español, español latinoamericano e inglés.
                foreach (['es', 'es-419', 'en'] as $preferredLanguage) {
                    foreach ($entries as $entry) {
                        if (
                            ($entry['language']['name'] ?? '') === $preferredLanguage
                            && !empty($entry['short_effect'])
                        ) {
                            $description = $entry;
                            $language = $preferredLanguage;
                            break 2;
                        }
                    }
                }

                if (!$description) {
                    $skipped++;
                    $bar->advance();
                    continue;
                }

                if (!$dryRun) {
                    AbilityDescription::updateOrCreate(
                        ['ability_id' => $ability->id],
                        [
                            'short_description' => $description['short_effect'],
                            'detailed_description' => $description['effect'] ?? null,
                        ]
                    );
                }

                $languages[$language]++;
                $imported++;
            } catch (Throwable $exception) {
                $failed++;
                $this->newLine();

                $this->error(
                    "Error con {$ability->name}: {$exception->getMessage()}"
                );
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info('Resultado de la importación:');
        $this->line("Procesadas: {$abilities->count()}");
        $this->line("Importadas: {$imported}");
        $this->line("  Español: {$languages['es']}");
        $this->line("  Español latinoamericano: {$languages['es-419']}");
        $this->line("  Inglés: {$languages['en']}");
        $this->line("Sin descripción: {$skipped}");
        $this->line("Errores: {$failed}");

        if ($dryRun) {
            $this->warn('Simulación finalizada. No se modificó la base de datos.');
        }

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}