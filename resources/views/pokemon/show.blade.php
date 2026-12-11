
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Consulta las características, estadísticas y habilidades de {{ $pokemon->name }} en PokedexExplorer.">

    <title>{{ ucfirst(str_replace('-', ' ', $pokemon->name)) }} | PokedexExplorer</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-pokedex">
        <div class="container">
            <a class="brand-pokedex fs-4" href="{{ route('home') }}">
                POKEDEX<span>EXPLORER</span>
            </a>

            <a href="{{ route('pokemon.index') }}" class="btn btn-outline-light btn-sm">
                Volver a la Pokédex
            </a>
        </div>
    </nav>

    @php
        $name = ucfirst(str_replace('-', ' ', $pokemon->name));

        $image = data_get($pokemon->sprites, 'other.official-artwork.front_default')
            ?: data_get($pokemon->sprites, 'front_default');

        $statLabels = [
            'hp' => 'PS',
            'attack' => 'Ataque',
            'defense' => 'Defensa',
            'special-attack' => 'Ataque especial',
            'special-defense' => 'Defensa especial',
            'speed' => 'Velocidad',
        ];

        $totalStats = $pokemon->stats->sum('base_stat');
    @endphp

    <main class="container py-5">

        <div class="pokemon-detail-header mb-4">
            <a href="{{ route('pokemon.index') }}" class="pokemon-back-link">
                <span aria-hidden="true">←</span> Volver a todos los Pokémon
            </a>

            <div class="d-flex align-items-center gap-3 mt-4 flex-wrap">
                <span class="pokemon-detail-number">
                    #{{ str_pad($pokemon->pokeapi_id, 4, '0', STR_PAD_LEFT) }}
                </span>

                <h1 class="pokemon-detail-title text-capitalize mb-0">
                    {{ $name }}
                </h1>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-3">
                @foreach ($pokemon->types as $type)
                    <span class="pokemon-type type-{{ $type->slug }}">
                        {{ ucfirst($type->name) }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="row g-4">

            {{-- Imagen e información general --}}
            <div class="col-12 col-lg-5">
                <section class="pokemon-detail-artwork h-100">

                    <div class="pokemon-detail-artwork-number">
                        #{{ str_pad($pokemon->pokeapi_id, 4, '0', STR_PAD_LEFT) }}
                    </div>

                    @if ($image)
                        <img
                            src="{{ $image }}"
                            alt="{{ $name }}"
                            class="pokemon-detail-image"
                        >
                    @else
                        <div class="pokemon-detail-no-image">
                            Imagen no disponible
                        </div>
                    @endif

                    <div class="pokemon-detail-basic-info">
                        <div>
                            <span>Altura</span>
                            <strong>
                                {{ $pokemon->height !== null ? number_format($pokemon->height / 10, 1, ',', '.') . ' m' : '—' }}
                            </strong>
                        </div>

                        <div>
                            <span>Peso</span>
                            <strong>
                                {{ $pokemon->weight !== null ? number_format($pokemon->weight / 10, 1, ',', '.') . ' kg' : '—' }}
                            </strong>
                        </div>

                        <div>
                            <span>Experiencia base</span>
                            <strong>{{ $pokemon->base_experience ?? '—' }}</strong>
                        </div>
                    </div>

                </section>
            </div>

            {{-- Información y estadísticas --}}
            <div class="col-12 col-lg-7">

                <section class="pokemon-detail-panel mb-4">
                    <h2 class="pokemon-section-title">Información general</h2>

                    <div class="pokemon-info-grid">
                        <div class="pokemon-info-item">
                            <span>Pokémon</span>
                            <strong class="text-capitalize">
                                {{ $pokemon->species?->name
                                    ? str_replace('-', ' ', $pokemon->species->name)
                                    : $name }}
                            </strong>
                        </div>

                        <div class="pokemon-info-item">
                            <span>Generación</span>
                            <strong>
                                {{ $pokemon->generation
                                    ? strtoupper(str_replace('generation-', 'Gen ', $pokemon->generation->name))
                                    : '—' }}
                            </strong>
                        </div>

                        <div class="pokemon-info-item">
                            <span>Forma predeterminada</span>
                            <strong>{{ $pokemon->is_default ? 'Sí' : 'No' }}</strong>
                        </div>

                        <div class="pokemon-info-item">
                            <span>Orden Pokédex</span>
                            <strong>{{ $pokemon->pokemon_order ?? '—' }}</strong>
                        </div>
                    </div>
                </section>

                <section class="pokemon-detail-panel mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="pokemon-section-title mb-0">Estadísticas base</h2>

                        <span class="pokemon-total-stats">
                            Total: {{ $totalStats }}
                        </span>
                    </div>

                    @foreach ($pokemon->stats->sortBy(function ($stat) use ($statLabels) {
                        return array_search($stat->stat_name, array_keys($statLabels));
                    }) as $stat)

                        @php
                            $percentage = min(100, ($stat->base_stat / 255) * 100);
                        @endphp

                        <div class="pokemon-stat-row">
                            <div class="pokemon-stat-name">
                                {{ $statLabels[$stat->stat_name] ?? ucfirst($stat->stat_name) }}
                            </div>

                            <div class="pokemon-stat-value">
                                {{ $stat->base_stat }}
                            </div>

                            <div class="pokemon-stat-track">
                                <div
                                    class="pokemon-stat-fill"
                                    style="width: {{ $percentage }}%"
                                ></div>
                            </div>
                        </div>

                    @endforeach
                </section>

                <section class="pokemon-detail-panel">
                    <h2 class="pokemon-section-title">Habilidades</h2>

                    @forelse ($pokemon->abilities->sortBy('pivot.slot') as $ability)
                        <div class="pokemon-ability-item">
                            <div>
                                <strong class="text-capitalize">
                                    {{ str_replace('-', ' ', $ability->name) }}
                                </strong>

                                @if ($ability->pivot->is_hidden)
                                    <span class="pokemon-hidden-ability">
                                        Habilidad oculta
                                    </span>
                                @endif
                            </div>

                            <span class="pokemon-ability-slot">
                                Ranura {{ $ability->pivot->slot }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted-pokedex mb-0">
                            No hay habilidades disponibles.
                        </p>
                    @endforelse
                </section>

            </div>
        </div>

                {{-- Árbol evolutivo --}}
        @if (!empty($evolutionTree))
            <section class="pokemon-detail-panel mt-5">
                <h2 class="pokemon-section-title mb-4">
                    Cadena evolutiva
                </h2>

                <p class="text-muted-pokedex mb-4">
                    Descubre las evoluciones y las condiciones necesarias
                    para que este Pokémon evolucione.
                </p>

                @include('pokemon.partials.moves', [
                    'moves' => $moves,
                    'moveMethodLabels' => $moveMethodLabels,
                 'moveCategoryLabels' => $moveCategoryLabels
                ])
            </section>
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
