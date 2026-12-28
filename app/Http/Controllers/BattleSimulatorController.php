<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Move;
use App\Models\Pokemon;
use App\Services\TypeEffectivenessService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BattleSimulatorController extends Controller
{
    public function __construct(
        private TypeEffectivenessService $effectivenessService
    ) {
    }

    public function index(Request $request)
    {
        $pokemons = Pokemon::query()
            ->where('is_default', true)
            ->with(['types', 'stats'])
            ->orderBy('name')
            ->get();

        $generations = Generation::orderBy('pokeapi_id')->get();

        $selectedPokemon = [];
        $battleStats = [];
        $levels = [];

        foreach (['pokemon_1', 'pokemon_2'] as $field) {
            $pokemonId = $request->input($field);

            $pokemon = $pokemonId
                ? $pokemons->firstWhere('id', $pokemonId)
                : null;

            $selectedPokemon[$field] = $pokemon;

            $number = $field === 'pokemon_1' ? 1 : 2;

            $level = max(
                1,
                min(100, (int) $request->input('level_' . $number, 50))
            );

            $levels[$field] = $level;

            if ($pokemon) {
                $battleStats[$field] = $this->calculateBattleStats(
                    $pokemon,
                    $level
                );

                $battleStats[$field]['level'] = $level;
            }
        }

        $moves = [];

        foreach ($selectedPokemon as $field => $pokemon) {
            $moves[$field] = collect();

            if (!$pokemon) {
                continue;
            }

            $moves[$field] = $pokemon->moves()
                ->with('type')
                ->whereNotNull('power')
                ->where('power', '>', 0)
                ->whereIn('damage_class', ['physical', 'special'])
                ->get()
                ->unique('id')
                ->sortBy('name')
                ->values()
                ->map(function ($move) {
                    $move->display_name = $this->getMoveDisplayName($move);

                    return $move;
                });
        }

        return view('battle.index', [
            'pokemons' => $pokemons,
            'generations' => $generations,
            'selectedPokemon' => $selectedPokemon,
            'moves' => $moves,
            'battleStats' => $battleStats,
            'levels' => $levels,
        ]);
    }

    private function calculateBattleStats(
        Pokemon $pokemon,
        int $level
    ): array {
        $stats = $pokemon->stats->pluck('base_stat', 'stat_name');

        $calculated = [];

        foreach ([
            'hp',
            'attack',
            'defense',
            'special-attack',
            'special-defense',
            'speed',
        ] as $statName) {
            $baseStat = (int) ($stats[$statName] ?? 1);

            $intermediate = floor(
                ((2 * $baseStat + 31) * $level) / 100
            );

            if ($statName === 'hp') {
                $calculated[$statName] = (int) (
                    $intermediate + $level + 10
                );
            } else {
                $calculated[$statName] = (int) (
                    $intermediate + 5
                );
            }
        }

        return $calculated;
    }

    private function getMoveDisplayName(Move $move): string
    {
        $names = $move->names ?? [];

        $spanishName = collect($names)->first(function ($entry) {
            return ($entry['language']['name'] ?? null) === 'es';
        });

        if (!$spanishName) {
            $spanishName = collect($names)->first(function ($entry) {
                return ($entry['language']['name'] ?? null) === 'es-419';
            });
        }

        return $spanishName['name']
            ?? ucfirst(str_replace('-', ' ', $move->name));
    }

    /**
     * Calcula el daño y comprueba la precisión del movimiento.
     */
    private function calculateDamage(
        Move $move,
        Pokemon $attacker,
        Pokemon $defender,
        array $attackerStats,
        array $defenderStats,
        int $generationId
    ): array {
        $accuracy = $move->accuracy === null
            ? 100
            : (int) $move->accuracy;

        if (random_int(1, 100) > $accuracy) {
            return [
                'damage' => 0,
                'effectiveness' => 1.0,
                'stab' => 1.0,
                'critical' => false,
                'hit' => false,
            ];
        }

        $attackStat = $move->damage_class === 'physical'
            ? 'attack'
            : 'special-attack';

        $defenseStat = $move->damage_class === 'physical'
            ? 'defense'
            : 'special-defense';

        $attack = max(1, $attackerStats[$attackStat]);
        $defense = max(1, $defenderStats[$defenseStat]);

        $level = $attackerStats['level'] ?? 50;
        $power = (int) $move->power;

        $baseDamage = floor(
            (
                (
                    (2 * $level / 5 + 2)
                    * $power
                    * $attack
                    / $defense
                ) / 50
            ) + 2
        );

        $attackerTypeIds = $attacker->types->pluck('id')->all();
        $defenderTypeIds = $defender->types->pluck('id')->all();

        $stab = in_array(
            $move->type_id,
            $attackerTypeIds
        ) ? 1.5 : 1.0;

        $effectiveness = $this->effectivenessService->calculate(
            (int) $move->type_id,
            $defenderTypeIds,
            $generationId
        );

        $effectiveness ??= 1.0;

        if ($effectiveness == 0.0) {
            return [
                'damage' => 0,
                'effectiveness' => 0,
                'stab' => $stab,
                'critical' => false,
                'hit' => true,
            ];
        }

        $random = random_int(85, 100) / 100;

        $damage = (int) floor(
            $baseDamage * $stab * $effectiveness * $random
        );

        return [
            'damage' => max(1, $damage),
            'effectiveness' => $effectiveness,
            'stab' => $stab,
            'critical' => false,
            'hit' => true,
        ];
    }

    /**
     * Ejecuta una simulación completa de combate.
     */
    public function playTurn(Request $request)
    {
        $validated = $request->validate([
            'generation_id' => ['required', 'exists:generations,id'],
            'pokemon_1' => ['required', 'integer'],
            'pokemon_2' => ['required', 'integer'],
            'level_1' => ['required', 'integer', 'min:1', 'max:100'],
            'level_2' => ['required', 'integer', 'min:1', 'max:100'],
            'moves_1' => ['required', 'array', 'min:1', 'max:4'],
            'moves_1.*' => ['required', 'distinct', 'exists:moves,id'],
            'moves_2' => ['required', 'array', 'min:1', 'max:4'],
            'moves_2.*' => ['required', 'distinct', 'exists:moves,id'],
        ]);

        $pokemon1 = Pokemon::query()
            ->where('is_default', true)
            ->with(['types', 'stats'])
            ->findOrFail($validated['pokemon_1']);

        $pokemon2 = Pokemon::query()
            ->where('is_default', true)
            ->with(['types', 'stats'])
            ->findOrFail($validated['pokemon_2']);

        $moves1 = $pokemon1->moves()
            ->with('type')
            ->whereIn('moves.id', $validated['moves_1'])
            ->whereNotNull('power')
            ->where('power', '>', 0)
            ->whereIn('damage_class', ['physical', 'special'])
            ->get()
            ->unique('id')
            ->values();

        $moves2 = $pokemon2->moves()
            ->with('type')
            ->whereIn('moves.id', $validated['moves_2'])
            ->whereNotNull('power')
            ->where('power', '>', 0)
            ->whereIn('damage_class', ['physical', 'special'])
            ->get()
            ->unique('id')
            ->values();

        if (
            $moves1->count() !== count($validated['moves_1'])
            || $moves2->count() !== count($validated['moves_2'])
        ) {
            throw ValidationException::withMessages([
                'moves_1' => 'Uno o varios movimientos no pertenecen al Pokémon seleccionado o no son válidos.',
            ]);
        }

        $generationId = (int) $validated['generation_id'];

        $stats1 = $this->calculateBattleStats(
            $pokemon1,
            (int) $validated['level_1']
        );

        $stats1['level'] = (int) $validated['level_1'];

        $stats2 = $this->calculateBattleStats(
            $pokemon2,
            (int) $validated['level_2']
        );

        $stats2['level'] = (int) $validated['level_2'];

        $maxHp1 = $stats1['hp'];
        $maxHp2 = $stats2['hp'];

        $hp1 = $maxHp1;
        $hp2 = $maxHp2;

        $turnLog = [];
        $turn = 0;
        $maxTurns = 100;

        while ($hp1 > 0 && $hp2 > 0 && $turn < $maxTurns) {
            $turn++;

            $move1 = $moves1->random();
            $move2 = $moves2->random();

            $actions = [
                [
                    'pokemon' => $pokemon1,
                    'defender' => $pokemon2,
                    'move' => $move1,
                    'attacker_stats' => $stats1,
                    'defender_stats' => $stats2,
                    'attacker_hp' => &$hp1,
                    'defender_hp' => &$hp2,
                    'defender_max_hp' => $maxHp2,
                ],
                [
                    'pokemon' => $pokemon2,
                    'defender' => $pokemon1,
                    'move' => $move2,
                    'attacker_stats' => $stats2,
                    'defender_stats' => $stats1,
                    'attacker_hp' => &$hp2,
                    'defender_hp' => &$hp1,
                    'defender_max_hp' => $maxHp1,
                ],
            ];

            $priority1 = (int) ($move1->priority ?? 0);
            $priority2 = (int) ($move2->priority ?? 0);

            $speed1 = $stats1['speed'];
            $speed2 = $stats2['speed'];

            $pokemon1First = $priority1 > $priority2
                || (
                    $priority1 === $priority2
                    && $speed1 > $speed2
                )
                || (
                    $priority1 === $priority2
                    && $speed1 === $speed2
                    && random_int(0, 1) === 0
                );

            if (!$pokemon1First) {
                $actions = array_reverse($actions);
            }

            foreach ($actions as $action) {
                if ($action['attacker_hp'] <= 0 || $action['defender_hp'] <= 0) {
                    continue;
                }

                $move = $action['move'];

                $result = $this->calculateDamage(
                    $move,
                    $action['pokemon'],
                    $action['defender'],
                    $action['attacker_stats'],
                    $action['defender_stats'],
                    $generationId
                );

                $damage = $result['damage'];

                $action['defender_hp'] = max(
                    0,
                    $action['defender_hp'] - $damage
                );

                $effectiveness = $result['effectiveness'];

                if (!$result['hit']) {
                    $message = $action['pokemon']->name
                        . ' usó ' . $this->getMoveDisplayName($move)
                        . ', pero falló.';
                } elseif ($effectiveness == 0.0) {
                    $message = $action['pokemon']->name
                        . ' usó ' . $this->getMoveDisplayName($move)
                        . ', pero no tuvo efecto.';
                } else {
                    $message = $action['pokemon']->name
                        . ' usó ' . $this->getMoveDisplayName($move)
                        . ' e hizo ' . $damage . ' puntos de daño.';

                    if ($effectiveness > 1) {
                        $message .= ' ¡Es supereficaz!';
                    } elseif ($effectiveness < 1) {
                        $message .= ' No es muy eficaz.';
                    }
                }

                $turnLog[] = [
                    'turn' => $turn,
                    'attacker' => $action['pokemon']->name,
                    'defender' => $action['defender']->name,
                    'move' => $this->getMoveDisplayName($move),
                    'damage' => $damage,
                    'hit' => $result['hit'],
                    'effectiveness' => $effectiveness,
                    'stab' => $result['stab'],
                    'remaining_hp' => $action['defender_hp'],
                    'max_hp' => $action['defender_max_hp'],
                    'message' => $message,
                ];
            }
        }

        $winner = null;

        if ($hp1 > 0 && $hp2 <= 0) {
            $winner = $pokemon1;
        } elseif ($hp2 > 0 && $hp1 <= 0) {
            $winner = $pokemon2;
        }

        return view('battle.result', [
            'pokemon1' => $pokemon1,
            'pokemon2' => $pokemon2,
            'stats1' => $stats1,
            'stats2' => $stats2,
            'hp1' => $hp1,
            'hp2' => $hp2,
            'maxHp1' => $maxHp1,
            'maxHp2' => $maxHp2,
            'winner' => $winner,
            'turnLog' => $turnLog,
            'turns' => $turn,
            'generation' => Generation::findOrFail($generationId),
        ]);
    }
}