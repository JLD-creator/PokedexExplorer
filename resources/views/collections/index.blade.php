
@extends('layouts.app')

@section('title', 'Mis colecciones | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Mis colecciones</h1>
            <p class="text-secondary mb-0">
                Organiza tus Pokémon en colecciones personales.
            </p>
        </div>

        <a href="{{ route('collections.create') }}" class="btn btn-danger mt-3 mt-md-0">
            Crear colección
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($collections->isEmpty())

        <div class="text-center py-5">
            <h2 class="h4 mb-3">Todavía no tienes colecciones</h2>

            <p class="text-secondary">
                Crea tu primera colección y empieza a organizar tus Pokémon.
            </p>

            <a href="{{ route('collections.create') }}" class="btn btn-danger mt-2">
                Crear mi primera colección
            </a>
        </div>

    @else

        <div class="row g-4">

            @foreach ($collections as $collection)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card bg-dark border-secondary text-light h-100">

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h2 class="h5 card-title mb-0">
                                    {{ $collection->name }}
                                </h2>

                                @if ($collection->is_public)
                                    <span class="badge bg-success">Pública</span>
                                @else
                                    <span class="badge bg-secondary">Privada</span>
                                @endif
                            </div>

                            <p class="text-secondary">
                                {{ $collection->description ?: 'Sin descripción.' }}
                            </p>

                            <p class="mb-3">
                                <strong>{{ $collection->pokemons_count }}</strong>
                                Pokémon
                            </p>

                            <a href="{{ route('collections.show', $collection) }}"
                               class="btn btn-outline-light btn-sm">
                                Ver colección
                            </a>

                            <a href="{{ route('collections.edit', $collection) }}"
                               class="btn btn-outline-warning btn-sm">
                                Editar
                            </a>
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
