@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h1 class="h2">Simulador de combates</h1>
        <p class="text-muted">
            Prepara un combate entre dos Pokémon y configura sus movimientos.
        </p>
    </div>

    <form action="{{ route('battle.index') }}" method="GET">
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h2 class="h5 mb-0">Configuración del combate</h2>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="generation_id" class="form-label">
                            Generación para las efectividades
                        </label>

                        <select name="generation_id" id="generation_id" class="form-select">
                            @foreach($generations as $generation)
                                <option
                                    value="{{ $generation->id }}"
                                    @selected(request('generation_id') == $generation->id || (!request('generation_id') && $generation->pokeapi_id == 9))
                                >
                                    {{ $generation->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row g-4">
                    @foreach([1, 2] as $number)
                        @php
                            $field = 'pokemon_' . $number;
                            $pokemon = $selectedPokemon[$field];
                            $stats = $battleStats[$field] ?? [];
                        @endphp

                        <div class="col-lg-6">
                            <div class="border rounded p-3 h-100">
                                <h3 class="h5 mb-3">Pokémon {{ $number }}</h3>

                                <label for="{{ $field }}" class="form-label">
                                    Seleccionar Pokémon
                                </label>

                                <select
                                    name="{{ $field }}"
                                    id="{{ $field }}"
                                    class="form-select mb-3"
                                    required
                                >
                                    <option value="">Selecciona un Pokémon</option>

                                    @foreach($pokemons as $option)
                                        <option
                                            value="{{ $option->id }}"
                                            @selected($pokemon && $pokemon->id === $option->id)
                                        >
                                            {{ ucfirst($option->name) }}
                                        </option>
                                    @endforeach
                                </select>

                                <label for="level_{{ $number }}" class="form-label">
                                    Nivel
                                </label>

                                <input
                                    type="number"
                                    name="level_{{ $number }}"
                                    id="level_{{ $number }}"
                                    class="form-control mb-3"
                                    min="1"
                                    max="100"
                                    value="{{ $levels[$field] ?? 50 }}"
                                    required
                                >

                                @if($pokemon)
                                    <div class="text-center mb-3">
                                        @php
                                            $image = data_get($pokemon->sprites, 'other.official-artwork.front_default')
                                                ?? data_get($pokemon->sprites, 'front_default');
                                        @endphp

                                        @if($image)
                                            <img
                                                src="{{ $image }}"
                                                alt="{{ $pokemon->name }}"
                                                class="img-fluid"
                                                style="max-height: 150px;"
                                            >
                                        @endif

                                        <h4 class="h6 mb-2">
                                            {{ ucfirst($pokemon->name) }}
                                        </h4>

                                        <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">
                                            @foreach($pokemon->types as $type)
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($type->name) }}
                                                </span>
                                            @endforeach
                                        </div>

                                        <div class="border rounded p-3 text-start">
                                            <h5 class="h6 mb-3">
                                                Estadísticas de combate (nivel {{ $levels[$field] }})
                                            </h5>

                                            @php
                                                $statLabels = [
                                                    'hp' => 'PS',
                                                    'attack' => 'Ataque',
                                                    'defense' => 'Defensa',
                                                    'special-attack' => 'Ataque especial',
                                                    'special-defense' => 'Defensa especial',
                                                    'speed' => 'Velocidad',
                                                ];
                                            @endphp

                                            @foreach($statLabels as $statName => $label)
                                                <div class="mb-2">
                                                    <div class="d-flex justify-content-between small">
                                                        <span>{{ $label }}</span>
                                                        <strong>{{ $stats[$statName] ?? 0 }}</strong>
                                                    </div>

                                                    <div class="progress" style="height: 8px;">
                                                        <div
                                                            class="progress-bar"
                                                            role="progressbar"
                                                            style="width: {{ min(100, (($stats[$statName] ?? 0) / 300) * 100) }}%"
                                                        ></div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">
                                        Movimientos disponibles (máximo 4)
                                    </label>

                                    @if($moves[$field]->isNotEmpty())
                                        @for($slot = 1; $slot <= 4; $slot++)
                                            <select
                                                name="moves_{{ $number }}[]"
                                                class="form-select mb-2"
                                            >
                                                <option value="">Movimiento {{ $slot }}</option>

                                                @foreach($moves[$field] as $move)
                                                    <option
                                                        value="{{ $move->id }}"
                                                        @selected(in_array(
                                                            (string) $move->id,
                                                            (array) request('moves_' . $number, [])
                                                        ))
                                                    >
                                                        {{ $move->display_name }}
                                                        ({{ ucfirst($move->type->name ?? 'Sin tipo') }},
                                                        {{ $move->power }} potencia)
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endfor
                                    @else
                                        <p class="text-muted small">
                                            No hay movimientos disponibles para este Pokémon.
                                        </p>
                                    @endif
                                @else
                                    <p class="text-muted small mb-0">
                                        Selecciona un Pokémon y pulsa «Cargar Pokémon» para consultar sus movimientos.
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-outline-primary">
                        Cargar Pokémon
                    </button>
                </div>
            </div>
        </div>
    </form>

    @if($selectedPokemon['pokemon_1'] && $selectedPokemon['pokemon_2'])
        <form action="{{ route('battle.turn') }}" method="POST">
            @csrf

            <input type="hidden" name="generation_id" value="{{ request('generation_id', $generations->firstWhere('pokeapi_id', 9)?->id) }}">

            @foreach([1, 2] as $number)
                <input
                    type="hidden"
                    name="pokemon_{{ $number }}"
                    value="{{ $selectedPokemon['pokemon_' . $number]->id }}"
                >

                <input
                    type="hidden"
                    name="level_{{ $number }}"
                    value="{{ $levels['pokemon_' . $number] }}"
                >

                @foreach((array) request('moves_' . $number, []) as $moveId)
                    @if($moveId)
                        <input
                            type="hidden"
                            name="moves_{{ $number }}[]"
                            value="{{ $moveId }}"
                        >
                    @endif
                @endforeach
            @endforeach

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success btn-lg">
                    Iniciar combate
                </button>
            </div>
        </form>
    @endif
</div>
@endsection