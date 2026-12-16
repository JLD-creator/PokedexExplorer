<?php

namespace Database\Seeders;

use App\Models\Ability;
use App\Models\AbilityDescription;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class AbilityDescriptionSeeder extends Seeder
{
    private const MAIN_SOURCE = 'https://www.wikidex.net/wiki/Lista_de_habilidades';
    private const CONQUEST_SOURCE = 'https://www.wikidex.net/wiki/Habilidad_%28Pok%C3%A9mon_Conquest%29';

    public function run(): void
    {
        $mainHtml = $this->download(self::MAIN_SOURCE);
        $conquestHtml = $this->download(self::CONQUEST_SOURCE);

        $mainDescriptions = $this->readMainGameDescriptions($mainHtml);
        $conquestDescriptions = $this->readConquestDescriptions($conquestHtml);
        // Descripciones verificadas de habilidades que no aparecen
// correctamente identificadas en la tabla general de WikiDex.
$mainDescriptions['as-one-glastrier'] =
    'Combina los efectos de Nerviosismo y Relincho Blanco.';

$mainDescriptions['as-one-spectrier'] =
    'Combina los efectos de Nerviosismo y Relincho Negro.';

$mainDescriptions['dragons-maw'] =
    'Potencia los movimientos de tipo Dragón del usuario, aumentando su daño en un 50%.';
        $pending = Ability::query()
            ->whereDoesntHave('description')
            ->orderBy('name')
            ->get();

        $toCreate = [];
        $notFound = [];

        foreach ($pending as $ability) {
            $slug = $ability->name;

            // Las habilidades que no están en la lista principal se buscan
            // en la tabla específica de habilidades Pokémon de Conquest.
            $description = $mainDescriptions[$slug]
                ?? $conquestDescriptions[$slug]
                ?? null;

            if (!$description) {
                $notFound[] = $slug;
                continue;
            }

            $toCreate[$slug] = [
                'ability_id' => $ability->id,
                'short_description' => $description,
                'detailed_description' => null,
            ];
        }

        // No escribir nada si la fuente no cubre todas las habilidades
        // pendientes. Así evitamos una importación parcial o descripciones inventadas.
        if ($notFound !== []) {
            throw new RuntimeException(
                "No se encontraron descripciones verificables para estas habilidades: "
                . implode(', ', $notFound)
                . '. No se ha guardado ningún registro.'
            );
        }

        DB::transaction(function () use ($toCreate): void {
            foreach ($toCreate as $attributes) {
                AbilityDescription::firstOrCreate(
                    ['ability_id' => $attributes['ability_id']],
                    [
                        'short_description' => $attributes['short_description'],
                        'detailed_description' => $attributes['detailed_description'],
                    ]
                );
            }
        });

        $this->command?->info(
            'Descripciones añadidas: ' . count($toCreate)
            . '. Las descripciones que ya existían se han conservado.'
        );
    }

    private function download(string $url): string
    {
        return Http::withHeaders([
            'User-Agent' => 'PokedexExplorer/1.0 (ability descriptions import)',
        ])
            ->timeout(30)
            ->retry(2, 500)
            ->get($url)
            ->throw()
            ->body();
    }

    /**
     * Devuelve [slug => descripción en español] desde la tabla de habilidades
     * de los juegos principales de WikiDex.
     */
    private function readMainGameDescriptions(string $html): array
    {
        $xpath = $this->makeXPath($html);
        $result = [];

        foreach ($xpath->query('//table') as $table) {
            if (!$table instanceof DOMElement) {
                continue;
            }

            $rows = $xpath->query('.//tr', $table);
            $tableHasAbilityRows = false;

            foreach ($rows as $row) {
                $cells = $xpath->query('./th|./td', $row);

                // Columnas: número, nombre ES, nombre alternativo, inglés,
                // generación y descripción.
                if ($cells->length < 6) {
                    continue;
                }

                $englishName = $this->cleanText($cells->item(3)->textContent);
                $description = $this->cleanText($cells->item(5)->textContent);

                if ($englishName === '' || $description === '') {
                    continue;
                }

                if (Str::lower($englishName) === 'stench') {
                    $tableHasAbilityRows = true;
                }

                $slug = $this->toAbilitySlug($englishName);
                if ($slug !== null) {
                    $result[$slug] = $description;
                }
            }

            if ($tableHasAbilityRows) {
                return $result;
            }
        }

        throw new RuntimeException(
            'No se pudo localizar la tabla de habilidades principales de WikiDex.'
        );
    }

    /**
     * Devuelve [slug => descripción en español] desde la tabla «Habilidad Pokémon»
     * de Pokémon Conquest (no desde la tabla de habilidades de guerrero).
     */
    private function readConquestDescriptions(string $html): array
    {
        $xpath = $this->makeXPath($html);
        $result = [];

        foreach ($xpath->query('//table') as $table) {
            if (!$table instanceof DOMElement) {
                continue;
            }

            $rows = $xpath->query('.//tr', $table);
            $tableHasAquaBoost = false;
            $tableDescriptions = [];

            foreach ($rows as $row) {
                $cells = $xpath->query('./th|./td', $row);

                // Columnas: nombre inglés, nombre español, japonés,
                // efecto inglés, efecto español y Pokémon.
                if ($cells->length < 6) {
                    continue;
                }

                $englishName = $this->cleanText($cells->item(0)->textContent);
                $description = $this->cleanText($cells->item(4)->textContent);

                if ($englishName === '' || $description === '') {
                    continue;
                }

                if (Str::lower($englishName) === 'aqua boost') {
                    $tableHasAquaBoost = true;
                }

                $slug = $this->toAbilitySlug($englishName);
                if ($slug !== null) {
                    $tableDescriptions[$slug] = $description;
                }
            }

            if ($tableHasAquaBoost) {
                $result = $tableDescriptions;
                break;
            }
        }

        if ($result === []) {
            throw new RuntimeException(
                'No se pudo localizar la tabla «Habilidad Pokémon» de Pokémon Conquest en WikiDex.'
            );
        }

        return $result;
    }

    private function makeXPath(string $html): DOMXPath
    {
        $previous = libxml_use_internal_errors(true);

        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<?xml encoding="UTF-8">' . $html,
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }

    private function cleanText(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace('/\[[0-9]+\]/u', '', $value) ?? $value;
        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }

    private function toAbilitySlug(string $englishName): ?string
    {
        $normalized = Str::slug($englishName);

        // WikiDex escribe estos dos nombres unidos en algunas tablas,
        // mientras que PokéAPI utiliza sus identificadores con guion.
        $aliases = [
            'compoundeyes' => 'compound-eyes',
            'lightningrod' => 'lightning-rod',
        ];

        return $aliases[$normalized] ?? $normalized;
    }
}
