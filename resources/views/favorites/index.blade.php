
@extends('layouts.app')

@section('title', 'Mis favoritos | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Mis favoritos</h1>
            <p class="text-secondary mb-0">
                Tu colección personal de Pokémon favoritos.
            </p>
        </div>

        <a href="{{ route('pokemon.index') }}" class="btn btn-outline-light mt-3 mt-md-0">
            Explorar Pokédex
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($pokemons->isEmpty())

        <div class="text-center py-5">
            <h2 class="h4 mb-3">Todavía no tienes favoritos</h2>
            <p class="text-secondary">
                Explora la Pokédex y guarda los Pokémon que más te gusten.
            </p>
            <a href="{{ route('pokemon.index') }}" class="btn btn-danger mt-2">
                Explorar Pokémon
            </a>
        </div>

    @else

        <div class="row g-4">

            @foreach ($pokemons as $pokemon)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 bg-dark border-secondary text-light">

                        <a href="{{ route('pokemon.show', $pokemon) }}"
                           class="text-decoration-none">

                            <div class="p-3 text-center">
@php
    $image = data_get($pokemon->sprites, 'other.official-artwork.front_default')
        ?: data_get($pokemon->sprites, 'front_default');
@endphp

@if ($image)
    <img
        src="{{ $image }}"
        alt="{{ $pokemon->name }}"
        class="img-fluid"
        style="height: 150px; object-fit: contain;"
    >
@else
    <div class="text-secondary py-5">
        Imagen no disponible
    </div>
@endif
                            </div>

                            <div class="card-body text-center">
                                <p class="text-secondary mb-1">
                                    N.º {{ str_pad($pokemon->pokeapi_id, 4, '0', STR_PAD_LEFT) }}
                                </p>

                                <h2 class="h5 text-light text-capitalize">
                                    {{ $pokemon->name }}
                                </h2>

                                <div class="d-flex justify-content-center flex-wrap gap-2">
                                    @foreach ($pokemon->types as $type)
                                        <span class="badge bg-secondary">
                                            {{ $type->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </a>

                        <div class="card-footer border-secondary text-center">
                            <form method="POST"
                                  action="{{ route('favorites.destroy', $pokemon) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Quitar de favoritos
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        <div class="mt-4">
            {{ $pokemons->links() }}
        </div>

    @endif

</div>
@endsection
