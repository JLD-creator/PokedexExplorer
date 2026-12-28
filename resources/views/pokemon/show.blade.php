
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

    @include('partials.navbar')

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

            <div class="mt-4">
                @if (session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif
                @auth
                    @if (auth()->user()->favorites()->whereKey($pokemon->id)->exists())
                        <form method="POST" action="{{ route('favorites.destroy', $pokemon) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger">
                                Quitar de favoritos
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('favorites.store', $pokemon) }}">
                            @csrf

                            <button type="submit" class="btn btn-danger">
                                Añadir a favoritos
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-danger">
                        Inicia sesión para guardar en favoritos
                    </a>
                @endauth
            </div>
                        {{-- Pokédex personal --}}
            @auth
                <div class="card bg-dark border-secondary text-light mt-3">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Mi Pokédex personal</h2>

                        @if ($capture)
                            <div class="alert alert-success">
                                Este Pokémon está registrado como capturado.
                            </div>
                        @else
                            <p class="text-secondary">
                                ¿Has capturado este Pokémon? Regístralo aquí.
                            </p>
                        @endif

                        <form method="POST" action="{{ route('captures.store', $pokemon) }}">
                            @csrf

                            <div class="mb-3">
                                <label for="captured_at" class="form-label">
                                    Fecha de captura
                                </label>

                                <input
                                    type="date"
                                    name="captured_at"
                                    id="captured_at"
                                    class="form-control bg-dark text-light border-secondary"
                                    value="{{ old('captured_at', $capture?->captured_at?->format('Y-m-d')) }}"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">
                                    Notas personales
                                </label>

                                <textarea
                                    name="notes"
                                    id="notes"
                                    rows="3"
                                    maxlength="2000"
                                    class="form-control bg-dark text-light border-secondary"
                                    placeholder="Por ejemplo: dónde lo capturaste, nivel, naturaleza..."
                                >{{ old('notes', $capture?->notes) }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success">
                                {{ $capture ? 'Actualizar captura' : 'Marcar como capturado' }}
                            </button>
                        </form>

                        @if ($capture)
                            <form
                                method="POST"
                                action="{{ route('captures.destroy', $pokemon) }}"
                                class="mt-2"
                                onsubmit="return confirm('¿Quieres quitar este Pokémon de tu Pokédex personal?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Quitar de mi Pokédex
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <p class="text-secondary mt-3">
                    <a href="{{ route('login') }}">Inicia sesión</a>
                    para registrar este Pokémon en tu Pokédex personal.
                </p>
            @endauth
            @auth
    @php
        $userCollections = auth()->user()->collections()->orderBy('name')->get();
    @endphp

    @if ($userCollections->isNotEmpty())
        <form
            method="POST"
            action="{{ route('collections.pokemon.add', $userCollections->first()) }}"
            class="mt-3"
            id="add-to-collection-form"
        >
            @csrf
               <input type="hidden" name="pokemon_id" value="{{ $pokemon->id }}">
            <label for="collection_id" class="form-label">
                Añadir a una colección
            </label>

            <div class="d-flex flex-wrap gap-2">
                <select
                    name="collection_id"
                    id="collection_id"
                    class="form-select bg-dark text-light border-secondary"
                    required
                    onchange="document.getElementById('add-to-collection-form').action = '{{ url('/colecciones') }}/' + this.value + '/pokemon'"
                >
                    @foreach ($userCollections as $collection)
                        <option value="{{ $collection->id }}">
                            {{ $collection->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-outline-danger">
                    Añadir
                </button>
            </div>
        </form>
    @else
        <p class="text-secondary mt-3">
            Todavía no tienes colecciones.
            <a href="{{ route('collections.create') }}">Crear una colección</a>
        </p>
    @endif
@endauth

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
        @php
            $spanishName = collect($ability->names ?? [])
                ->firstWhere('language.name', 'es')['name']
                ?? collect($ability->names ?? [])
                    ->firstWhere('language.name', 'es-419')['name']
                    ?? null;

            $displayName = $spanishName
                ?? ucfirst(str_replace('-', ' ', $ability->name));

            $spanishEffect = collect($ability->effect_entries ?? [])
                ->firstWhere('language.name', 'es')['short_effect']
                ?? null;
        @endphp

        <div class="pokemon-ability-item">
            <div>
                <strong class="text-capitalize">
                    {{ $displayName }}
                </strong>

                @if ($ability->pivot->is_hidden)
                    <span class="pokemon-hidden-ability">
                        Habilidad oculta
                    </span>
                @endif
                @if ($ability->description)
    <p class="text-muted-pokedex mb-0 mt-2">
        {{ $ability->description->short_description }}
    </p>

    @if ($ability->description->detailed_description)
        <p class="text-muted-pokedex small mb-0 mt-2">
            {{ $ability->description->detailed_description }}
        </p>
    @endif
@endif

                @if ($spanishEffect)
                    <p class="text-muted-pokedex mb-0 mt-1">
                        {{ $spanishEffect }}
                    </p>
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
        {{-- Descripción de la Pokédex --}}
@if ($description)
    <section class="pokemon-detail-panel mt-4">
        <h2 class="pokemon-section-title mb-3">
            Descripción de la Pokédex
        </h2>
        <div class="d-flex flex-wrap gap-2 mb-3">
    @if ($pokemon->species?->is_legendary)
        <span class="badge bg-warning text-dark">Legendario</span>
    @endif

    @if ($pokemon->species?->is_mythical)
        <span class="badge bg-danger">Singular</span>
    @endif

    @if ($pokemon->species?->is_baby)
        <span class="badge bg-info text-dark">Pokémon bebé</span>
    @endif
</div>
        <p class="text-muted-pokedex mb-0">
            {{ $description }}
        </p>
        @if (!empty($pokemon->cries['latest']) || !empty($pokemon->cries['legacy']))
    <div class="mt-4">
        <h3 class="pokemon-section-title mb-2">
            Grito del Pokémon
        </h3>

        <audio controls preload="none" class="w-100">
            <source
                src="{{ $pokemon->cries['latest'] ?? $pokemon->cries['legacy'] }}"
                type="audio/ogg"
            >
            Tu navegador no puede reproducir este audio.
        </audio>
    </div>
@endif
    </section>
@endif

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

        @include('pokemon.partials.evolution-tree', [
            'evolutionTree' => $evolutionTree
        ])
    </section>
@endif

{{-- Movimientos --}}
@include('pokemon.partials.moves', [
    'moves' => $moves,
    'moveMethodLabels' => $moveMethodLabels,
    'moveCategoryLabels' => $moveCategoryLabels
])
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