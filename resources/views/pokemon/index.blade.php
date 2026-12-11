
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explora Pokémon, consulta sus tipos y descubre sus características en PokedexExplorer.">

    <title>Pokédex | PokedexExplorer</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-pokedex">
        <div class="container">
            <a class="brand-pokedex fs-4" href="{{ route('home') }}">
                POKEDEX<span>EXPLORER</span>
            </a>

            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
                Inicio
            </a>
        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-5">
            <p class="text-uppercase text-danger fw-bold mb-2">
                Explora el mundo Pokémon
            </p>

            <h1 class="display-5 fw-bold">Pokédex</h1>

            <p class="text-muted-pokedex">
                Descubre Pokémon, consulta sus tipos y explora sus características.
            </p>
        </div>

        {{-- Buscador y filtros --}}
        <form action="{{ route('pokemon.index') }}" method="GET"
              class="pokemon-filters mb-5">

            <div class="row g-3">

                <div class="col-12 col-md-5">
                    <label for="search" class="form-label">Buscar Pokémon</label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control search-pokedex"
                        placeholder="Ej. Pikachu, Charizard..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-12 col-md-3">
                    <label for="type" class="form-label">Tipo</label>

                    <select name="type" id="type"
                            class="form-select search-pokedex">
                        <option value="">Todos los tipos</option>

                        @foreach ($types as $type)
                            <option
                                value="{{ $type->slug }}"
                                @selected(request('type') === $type->slug)
                            >
                                {{ ucfirst($type->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label for="generation" class="form-label">Generación</label>

                    <select name="generation" id="generation"
                            class="form-select search-pokedex">
                        <option value="">Todas</option>

                        @foreach ($generations as $generation)
                            <option
                                value="{{ $generation->id }}"
                                @selected((string) request('generation') === (string) $generation->id)
                            >
                                {{ strtoupper(str_replace('generation-', 'Gen ', $generation->name)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-pokedex flex-grow-1">
                        Buscar
                    </button>

                    <a href="{{ route('pokemon.index') }}"
                       class="btn btn-outline-light">
                        <span class="d-none d-lg-inline">Limpiar</span>
                        <span class="d-lg-none">×</span>
                    </a>
                </div>

            </div>
        </form>

        {{-- Resultados --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">Pokémon encontrados</h2>

            <span class="text-muted-pokedex">
                {{ number_format($pokemons->total(), 0, ',', '.') }} resultados
            </span>
        </div>

        <div class="row g-4">

            @forelse ($pokemons as $pokemon)

                @php
                    $officialArtwork = data_get(
                        $pokemon->sprites,
                        'other.official-artwork.front_default'
                    );

                    $image = $officialArtwork
                        ?: data_get($pokemon->sprites, 'front_default');
                @endphp

                <div class="col-6 col-md-4 col-lg-3">

                    <a href="{{ route('pokemon.show', $pokemon->slug) }}"
   class="pokemon-card-link">

    <article class="pokemon-card h-100 text-center">

                        <div class="pokemon-number">
                            #{{ str_pad($pokemon->pokeapi_id, 4, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="pokemon-image-container">
                            @if ($image)
                                <img
                                    src="{{ $image }}"
                                    alt="{{ $pokemon->name }}"
                                    class="pokemon-image"
                                    loading="lazy"
                                >
                            @else
                                <div class="pokemon-no-image">
                                    Imagen no disponible
                                </div>
                            @endif
                        </div>

                        <h3 class="h5 fw-bold text-capitalize mb-3">
                            {{ str_replace('-', ' ', $pokemon->name) }}
                        </h3>

                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            @foreach ($pokemon->types as $type)
                                <span class="pokemon-type type-{{ $type->slug }}">
                                    {{ ucfirst($type->name) }}
                                </span>
                            @endforeach
                        </div>

                        @if ($pokemon->generation)
                            <p class="pokemon-generation mt-3 mb-0">
                                {{ strtoupper(str_replace('generation-', 'Generación ', $pokemon->generation->name)) }}
                            </p>
                        @endif

                        </article>
</a>

                </div>

            @empty

                <div class="col-12">
                    <div class="pokemon-empty text-center py-5">
                        <h3>No se encontraron Pokémon</h3>

                        <p class="text-muted-pokedex mb-3">
                            Prueba con otro nombre o cambia los filtros.
                        </p>

                        <a href="{{ route('pokemon.index') }}"
                           class="btn btn-pokedex">
                            Ver todos los Pokémon
                        </a>
                    </div>
                </div>

            @endforelse

        </div>

        {{-- Paginación --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $pokemons->links('pagination::bootstrap-5') }}
        </div>

    </main>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1">
                PokedexExplorer © {{ date('Y') }}
            </p>

            <small>
                Proyecto independiente y no afiliado a Nintendo,
                Game Freak ni The Pokémon Company.
            </small>
        </div>
    </footer>

</body>
</html>
