@extends('layouts.app')

@section('title', $collection->name . ' | PokedexExplorer')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">{{ $collection->name }}</h1>
            <p class="text-secondary mb-1">
                {{ $collection->description ?: 'Sin descripción.' }}
            </p>

            @if ($collection->is_public)
                <span class="badge bg-success">Pública</span>
            @else
                <span class="badge bg-secondary">Privada</span>
            @endif
        </div>

       @if (auth()->check() && auth()->user()->id === $collection->user_id)
    <a href="{{ route('collections.index') }}" class="btn btn-danger mt-3 mt-md-0">
        Volver a mis colecciones
    </a>
@else
    <a href="{{ route('collections.public') }}" class="btn btn-danger mt-3 mt-md-0">
        Volver a colecciones públicas
    </a>
@endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($collection->pokemons->isEmpty())
        <div class="text-center py-5">
            <h2 class="h4">Esta colección está vacía</h2>
            <p class="text-secondary">
                <p class="text-warning">
    Usuario conectado: {{ auth()->id() ?? 'Invitado' }} |
    Propietario de colección: {{ $collection->user_id }}
</p>
    @if (auth()->id() === $collection->user_id)
        Busca Pokémon en la Pokédex y añádelos a esta colección.
    @else
        Esta colección todavía no contiene Pokémon.
    @endif
</p>
            <a href="{{ route('pokemon.index') }}" class="btn btn-danger mt-2">
                Explorar Pokédex
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach ($collection->pokemons as $pokemon)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card bg-dark border-secondary text-light h-100">
                        @php
                            $image = data_get($pokemon->sprites, 'other.official-artwork.front_default')
                                ?: data_get($pokemon->sprites, 'front_default');
                        @endphp

                        @if ($image)
                            <img
                                src="{{ $image }}"
                                class="card-img-top p-3"
                                alt="{{ $pokemon->name }}"
                                style="height: 180px; object-fit: contain;"
                            >
                        @else
                            <div class="text-secondary text-center py-5">
                                Imagen no disponible
                            </div>
                        @endif

                        <div class="card-body">
                            <p class="text-secondary mb-1">
                                #{{ str_pad($pokemon->pokeapi_id, 4, '0', STR_PAD_LEFT) }}
                            </p>

                            <h2 class="h5 text-capitalize">
                                {{ $pokemon->name }}
                            </h2>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                @foreach ($pokemon->types as $type)
                                    <span class="badge bg-secondary">
                                        {{ $type->name }}
                                    </span>
                                @endforeach
                            </div>

                            <a
                                href="{{ route('pokemon.show', $pokemon) }}"
                                class="btn btn-outline-light btn-sm"
                            >
                                Ver ficha
                            </a>
                            @if (auth()->id() === $collection->user_id)
                            <form
                                method="POST"
                                action="{{ route('collections.pokemon.remove', [$collection, $pokemon]) }}"
                                class="d-inline"
                                onsubmit="return confirm('¿Quieres quitar este Pokémon de la colección?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Quitar
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection