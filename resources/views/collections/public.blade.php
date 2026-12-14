
@extends('layouts.app')

@section('title', 'Explorar colecciones | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="text-light mb-2">Explorar colecciones</h1>
            <p class="text-secondary mb-0">
                Descubre las colecciones públicas de otros entrenadores.
            </p>
        </div>

        <a href="{{ route('collections.index') }}"
           class="btn btn-outline-light">
            Mis colecciones
        </a>
    </div>

    @if ($collections->isEmpty())
        <div class="card bg-dark border-secondary text-light">
            <div class="card-body text-center py-5">
                <h2 class="h5">Todavía no hay colecciones públicas</h2>
                <p class="text-secondary mb-0">
                    Cuando otros entrenadores compartan sus colecciones,
                    aparecerán aquí.
                </p>
            </div>
        </div>
    @else

        <div class="row g-4">

            @foreach ($collections as $collection)
                <div class="col-md-6 col-lg-4">

                    <div class="card bg-dark border-secondary text-light h-100">
                        <div class="card-body d-flex flex-column">

                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <h2 class="h5 mb-0">
                                    {{ $collection->name }}
                                </h2>

                                <span class="badge bg-success">
                                    Pública
                                </span>
                            </div>

                            <p class="text-secondary small mb-3">
                                {{ $collection->description ?: 'Sin descripción.' }}
                            </p>

                            <div class="mt-auto">
                                <p class="small text-secondary mb-2">
                                    Creada por:
                                    <span class="text-light">
                                        {{ $collection->user->name }}
                                    </span>
                                </p>

                                <p class="small text-secondary mb-3">
                                    Pokémon:
                                    <span class="text-light">
                                        {{ $collection->pokemons_count }}
                                    </span>
                                </p>

                                <a href="{{ route('collections.show', $collection) }}"
                                   class="btn btn-outline-danger w-100">
                                    Ver colección
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        <div class="mt-4">
            {{ $collections->links() }}
        </div>

    @endif

</div>
@endsection
