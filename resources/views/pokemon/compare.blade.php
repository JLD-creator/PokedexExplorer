<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Compara estadísticas, tipos, habilidades y características de dos Pokémon en PokedexExplorer.">

    <title>Comparador Pokémon | PokedexExplorer</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

@include('partials.navbar')

@php
    $statLabels = [
        'hp' => 'PS',
        'attack' => 'Ataque',
        'defense' => 'Defensa',
        'special-attack' => 'Ataque especial',
        'special-defense' => 'Defensa especial',
        'speed' => 'Velocidad',
        'total' => 'Total',
    ];

    $getImage = function ($pokemon) {
        return data_get($pokemon->sprites, 'other.official-artwork.front_default')
            ?: data_get($pokemon->sprites, 'front_default');
    };

    $formatName = function ($name) {
        return ucfirst(str_replace('-', ' ', $name));
    };

    $formatHeight = function ($height) {
        return number_format($height / 10, 1, ',', '.') . ' m';
    };

    $formatWeight = function ($weight) {
        return number_format($weight / 10, 1, ',', '.') . ' kg';
    };
@endphp

<main class="container py-5">

    <div class="mb-5">
        <p class="text-uppercase text-danger fw-bold mb-2">
            Analiza y compara
        </p>

        <h1 class="display-5 fw-bold">
            Comparador Pokémon
        </h1>

        <p class="text-muted-pokedex">
            Descubre las diferencias entre dos Pokémon y averigua cuál destaca en cada característica.
        </p>
    </div>

    {{-- Formulario de selección --}}
    <section class="pokemon-detail-panel mb-5">

        <h2 class="pokemon-section-title mb-4">
            Selecciona los Pokémon
        </h2>

        <form action="{{ route('pokemon.compare') }}" method="GET">

            <div class="row g-4">

                <div class="col-12 col-md-5">
                    <label for="pokemon_1" class="form-label">
                        Primer Pokémon
                    </label>

                    <select
                        name="pokemon_1"
                        id="pokemon_1"
                        class="form-select search-pokedex"
                        required
                    >
                        <option value="">Selecciona un Pokémon</option>

                        @foreach ($pokemons as $pokemon)
                            <option
                                value="{{ $pokemon->id }}"
                                @selected((string) request('pokemon_1') === (string) $pokemon->id)
                            >
                                #{{ $pokemon->pokeapi_id }} -
                                {{ $formatName($pokemon->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex align-items-center justify-content-center">
                    <span class="display-5 fw-bold text-danger">
                        VS
                    </span>
                </div>

                <div class="col-12 col-md-5">
                    <label for="pokemon_2" class="form-label">
                        Segundo Pokémon
                    </label>

                    <select
                        name="pokemon_2"
                        id="pokemon_2"
                        class="form-select search-pokedex"
                        required
                    >
                        <option value="">Selecciona un Pokémon</option>

                        @foreach ($pokemons as $pokemon)
                            <option
                                value="{{ $pokemon->id }}"
                                @selected((string) request('pokemon_2') === (string) $pokemon->id)
                            >
                                #{{ $pokemon->pokeapi_id }} -
                                {{ $formatName($pokemon->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-5">
                    <label for="generation" class="form-label">
                        Generación para calcular las defensas
                    </label>

                    <select
                        name="generation"
                        id="generation"
                        class="form-select search-pokedex"
                    >
                        @foreach ($generations as $generation)
                            <option
                                value="{{ $generation->id }}"
                                @selected(
                                    (string) request('generation', $comparison['generation'] ?? $generations->last()?->id)
                                    === (string) $generation->id
                                )
                            >
                                {{ strtoupper(str_replace('generation-', 'Generación ', $generation->name)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-pokedex">
                        Comparar Pokémon
                    </button>

                    <a href="{{ route('pokemon.compare') }}"
                       class="btn btn-outline-light">
                        Limpiar
                    </a>
                </div>

            </div>

        </form>

    </section>

    {{-- Resultados --}}
    @if ($pokemon1 && $pokemon2 && $comparison)

        {{-- Presentación de los Pokémon --}}
        <section class="row g-4 mb-5">

            @foreach ([$pokemon1, $pokemon2] as $pokemon)

                @php
                    $image = $getImage($pokemon);
                @endphp

                <div class="col-12 col-md-6">

                    <div class="pokemon-detail-panel text-center h-100">

                        <p class="pokemon-number">
                            #{{ str_pad($pokemon->pokeapi_id, 4, '0', STR_PAD_LEFT) }}
                        </p>

                        @if ($image)
                            <img
                                src="{{ $image }}"
                                alt="{{ $pokemon->name }}"
                                class="pokemon-image mb-3"
                                style="max-width: 220px; width: 100%;"
                            >
                        @else
                            <div class="pokemon-no-image mb-3">
                                Imagen no disponible
                            </div>
                        @endif

                        <h2 class="pokemon-section-title text-capitalize">
                            {{ $formatName($pokemon->name) }}
                        </h2>

                        <div class="d-flex justify-content-center flex-wrap gap-2 mt-3">

                            @foreach ($pokemon->types as $type)
                                <span class="pokemon-type type-{{ $type->slug }}">
                                    {{ ucfirst($type->name) }}
                                </span>
                            @endforeach

                        </div>

                    </div>

                </div>

            @endforeach

        </section>

        {{-- Estadísticas --}}
        <section class="pokemon-detail-panel mb-5">

            <h2 class="pokemon-section-title mb-4">
                Comparación de estadísticas
            </h2>

            @foreach ($statLabels as $key => $label)

                @php
                    $value1 = $comparison['stats1'][$key];
                    $value2 = $comparison['stats2'][$key];

                    $maxValue = max($value1, $value2, 1);
                    $width1 = ($value1 / $maxValue) * 100;
                    $width2 = ($value2 / $maxValue) * 100;

                    $isTotal = $key === 'total';
                @endphp

                <div class="mb-4">

                    <h3 class="h6 text-center mb-3">
                        {{ $label }}
                    </h3>

                    <div class="row align-items-center g-2">

                        <div class="col-2 text-end fw-bold">
                            {{ $value1 }}
                        </div>

                        <div class="col-8">

                            <div class="d-flex gap-2 align-items-center">

                                <div class="progress flex-fill"
                                     style="height: 12px; background: #333;">
                                    <div
                                        class="progress-bar bg-danger"
                                        style="width: {{ $width1 }}%"
                                    ></div>
                                </div>

                                <div class="progress flex-fill"
                                     style="height: 12px; background: #333;">
                                    <div
                                        class="progress-bar bg-primary"
                                        style="width: {{ $width2 }}%"
                                    ></div>
                                </div>

                            </div>

                        </div>

                        <div class="col-2 fw-bold">
                            {{ $value2 }}
                        </div>

                    </div>

                    @if (!$isTotal)
                        <p class="text-muted-pokedex small text-center mt-2 mb-0">
                            @if ($value1 > $value2)
                                Ventaja: {{ $formatName($pokemon1->name) }}
                            @elseif ($value2 > $value1)
                                Ventaja: {{ $formatName($pokemon2->name) }}
                            @else
                                Empate
                            @endif
                        </p>
                    @endif

                </div>

            @endforeach

            <div class="d-flex justify-content-center gap-4 mt-4 flex-wrap">
                <span>
                    <span class="badge bg-danger"> </span>
                    {{ $formatName($pokemon1->name) }}
                </span>

                <span>
                    <span class="badge bg-primary"> </span>
                    {{ $formatName($pokemon2->name) }}
                </span>
            </div>

        </section>

        {{-- Características físicas --}}
        <section class="pokemon-detail-panel mb-5">

            <h2 class="pokemon-section-title mb-4">
                Características físicas
            </h2>

            <div class="table-responsive">

                <table class="table table-dark table-bordered text-center align-middle">

                    <thead>
                        <tr>
                            <th>Característica</th>
                            <th>{{ $formatName($pokemon1->name) }}</th>
                            <th>{{ $formatName($pokemon2->name) }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <th>Altura</th>
                            <td>{{ $formatHeight($pokemon1->height) }}</td>
                            <td>{{ $formatHeight($pokemon2->height) }}</td>
                        </tr>

                        <tr>
                            <th>Peso</th>
                            <td>{{ $formatWeight($pokemon1->weight) }}</td>
                            <td>{{ $formatWeight($pokemon2->weight) }}</td>
                        </tr>

                        <tr>
                            <th>Experiencia base</th>
                            <td>{{ $pokemon1->base_experience ?? '—' }}</td>
                            <td>{{ $pokemon2->base_experience ?? '—' }}</td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </section>

        {{-- Habilidades --}}
        <section class="pokemon-detail-panel mb-5">

            <h2 class="pokemon-section-title mb-4">
                Habilidades
            </h2>

            <div class="row g-4">

                @foreach ([$pokemon1, $pokemon2] as $pokemon)

                    <div class="col-12 col-md-6">

                        <h3 class="h5 text-capitalize mb-3">
                            {{ $formatName($pokemon->name) }}
                        </h3>

                        @forelse ($pokemon->abilities as $ability)

                            <div class="mb-3 p-3 rounded"
                                 style="background: #252525;">

                                <div class="d-flex justify-content-between flex-wrap gap-2">

                                    <strong class="text-capitalize">
                                        {{ str_replace('-', ' ', $ability->name) }}
                                    </strong>

                                    @if ($ability->pivot->is_hidden)
                                        <span class="badge bg-secondary">
                                            Habilidad oculta
                                        </span>
                                    @endif

                                </div>

                                <p class="text-muted-pokedex small mt-2 mb-0">
                                    {{ $ability->description?->short_description
                                        ?? 'Descripción no disponible.' }}
                                </p>

                            </div>

                        @empty

                            <p class="text-muted-pokedex">
                                No hay habilidades disponibles.
                            </p>

                        @endforelse

                    </div>

                @endforeach

            </div>

        </section>

        {{-- Comparación defensiva --}}
        <section class="pokemon-detail-panel mb-5">

            <h2 class="pokemon-section-title mb-3">
                Comparación defensiva
            </h2>

            <p class="text-muted-pokedex mb-4">
                Debilidades, resistencias e inmunidades según la generación seleccionada.
            </p>

            <div class="row g-4">

                @foreach ([
                    ['pokemon' => $pokemon1, 'summary' => $comparison['defense1']],
                    ['pokemon' => $pokemon2, 'summary' => $comparison['defense2']],
                ] as $item)

                    <div class="col-12 col-md-6">

                        <h3 class="h5 text-capitalize mb-4">
                            {{ $formatName($item['pokemon']->name) }}
                        </h3>

                        @foreach ([
                            'weaknesses' => ['Debilidades', 'danger'],
                            'resistances' => ['Resistencias', 'success'],
                            'immunities' => ['Inmunidades', 'info'],
                        ] as $category => $config)

                            <div class="mb-4">

                                <h4 class="h6 text-{{ $config[1] }}">
                                    {{ $config[0] }}
                                </h4>

                                <div class="d-flex flex-wrap gap-2">

                                    @forelse ($item['summary'][$category] as $entry)

                                        <span class="pokemon-type type-{{ $entry['type']->slug }}">
                                            {{ ucfirst($entry['type']->name) }}
                                            ×{{ rtrim(rtrim(number_format($entry['multiplier'], 2), '0'), '.') }}
                                        </span>

                                    @empty

                                        <span class="text-muted-pokedex small">
                                            Ninguna
                                        </span>

                                    @endforelse

                                </div>

                            </div>

                        @endforeach

                    </div>

                @endforeach

            </div>

        </section>

    @else

        <div class="pokemon-empty text-center py-5">

            <h2 class="h4 mb-3">
                ¡Elige dos Pokémon para comenzar!
            </h2>

            <p class="text-muted-pokedex mb-0">
                Selecciona ambos Pokémon y pulsa «Comparar Pokémon» para descubrir sus diferencias.
            </p>

        </div>

    @endif

</main>

<footer class="py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1">PokedexExplorer © {{ date('Y') }}</p>

        <small>
            Proyecto independiente y no afiliado a Nintendo,
            Game Freak ni The Pokémon Company.
        </small>
    </div>
</footer>

</body>
</html>