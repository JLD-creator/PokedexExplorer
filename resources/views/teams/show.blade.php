@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $team->name }}</h1>
            <p class="text-muted mb-0">
                {{ $team->description ?: 'Sin descripción.' }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('teams.edit', $team) }}" class="btn btn-outline-secondary">
                Editar equipo
            </a>

            <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">
                Mis equipos
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mb-4">
        <h2 class="h5">Pokémon del equipo</h2>
        <p class="text-muted">
            {{ $team->pokemons->count() }} de 6 Pokémon
        </p>
    </div>

    <div class="row g-3 mb-5">
        @for ($position = 1; $position <= 6; $position++)
            @php
                $pokemon = $team->pokemons->firstWhere('pivot.position', $position);
            @endphp

            <div class="col-6 col-md-4 col-lg-2">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">

                        <span class="badge bg-secondary mb-2">
                            Posición {{ $position }}
                        </span>

                        @if ($pokemon)
                            @php
                                $image = $pokemon->official_artwork
                                    ?? $pokemon->front_default
                                    ?? null;
                            @endphp

                            @if ($image)
                                <img
                                    src="{{ $image }}"
                                    alt="{{ $pokemon->name }}"
                                    class="img-fluid mb-2"
                                    style="height: 110px; object-fit: contain;"
                                >
                            @endif

                            <h3 class="h6 text-capitalize">
                                {{ $pokemon->name }}
                            </h3>

                            <div class="d-flex flex-wrap justify-content-center gap-1 mb-3">
                                @foreach ($pokemon->types as $type)
                                    <span class="badge bg-secondary">
                                        {{ $type->name }}
                                    </span>
                                @endforeach
                            </div>

                            <form
                                action="{{ route('teams.pokemon.remove', [$team, $pokemon]) }}"
                                method="POST"
                                onsubmit="return confirm('¿Quieres quitar este Pokémon del equipo?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Quitar
                                </button>
                            </form>
                        @else
                            <div class="py-4">
                                <span class="text-muted">Vacío</span>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        @endfor
    </div>

    @if ($team->pokemons->count() < 6)
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Añadir Pokémon</h2>

                <form action="{{ route('teams.pokemon.add', $team) }}" method="POST">
                    @csrf

                    <div class="row align-items-end g-3">
                        <div class="col-md-9">
                            <label for="pokemon_id" class="form-label">
                                Selecciona un Pokémon
                            </label>

                            <select
                                name="pokemon_id"
                                id="pokemon_id"
                                class="form-select @error('pokemon_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Elige un Pokémon...</option>

                                @foreach ($availablePokemons as $availablePokemon)
                                    @if (!$team->pokemons->contains('id', $availablePokemon->id))
                                        <option
                                            value="{{ $availablePokemon->id }}"
                                            @selected(old('pokemon_id') == $availablePokemon->id)
                                        >
                                            {{ $availablePokemon->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>

                            @error('pokemon_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                Añadir
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Tu equipo está completo. Quita un Pokémon si quieres añadir otro.
        </div>
    @endif

</div>
@endsection