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

    {{-- Análisis del equipo --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h2 class="h5 mb-1">Análisis del equipo</h2>
                    <p class="text-muted mb-0">
                        Estadísticas y cobertura defensiva según la generación.
                    </p>
                </div>

                <form action="{{ route('teams.show', $team) }}" method="GET" class="d-flex gap-2 align-items-center">
                    <label for="generation" class="form-label mb-0">Generación</label>
                    <select name="generation" id="generation" class="form-select form-select-sm"
                            onchange="this.form.submit()">
                        @foreach ($generations as $generation)
                            <option value="{{ $generation->id }}"
                                @selected($selectedGeneration == $generation->id)>
                                {{ $generation->name ?: 'Generación ' . $generation->pokeapi_id }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if ($analysis && $analysis['team_size'] > 0)
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Pokémon en el equipo</div>
                            <div class="h3 mb-0">{{ $analysis['team_size'] }} / 6</div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Total de estadísticas base</div>
                            <div class="h3 mb-0">{{ number_format($analysis['total_stats']) }}</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Generación analizada</div>
                            <div class="h3 mb-0">
                                {{ $generations->firstWhere('id', $selectedGeneration)?->name
                                    ?? 'Generación seleccionada' }}
                            </div>
                        </div>
                    </div>
                </div>

                <h3 class="h6 mb-3">Estadísticas del equipo</h3>

                <div class="table-responsive mb-4">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Estadística</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Media por Pokémon</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($analysis['stats'] as $stat)
                                <tr>
                                    <td>{{ $stat['label'] }}</td>
                                    <td class="text-end">{{ number_format($stat['total']) }}</td>
                                    <td class="text-end">{{ number_format($stat['average'], 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h3 class="h6 mb-3">Distribución de tipos</h3>
                <p class="text-muted small">
                    Número de Pokémon del equipo que tienen cada tipo. No representa movimientos concretos.
                </p>

                @if (count($analysis['type_distribution']) > 0)
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach ($analysis['type_distribution'] as $type)
                            <span class="badge bg-secondary fs-6">
                                {{ ucfirst($type['type']) }}: {{ $type['count'] }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No hay tipos disponibles para analizar.</p>
                @endif

                <h3 class="h6 mb-3">Cobertura defensiva</h3>
                <p class="text-muted small">
                    Número de Pokémon vulnerables, resistentes o inmunes frente a cada tipo atacante.
                </p>

                <div class="table-responsive mb-4">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Tipo atacante</th>
                                <th class="text-center">Débiles</th>
                                <th class="text-center">Resistentes</th>
                                <th class="text-center">Inmunes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($analysis['defensive_coverage'] as $coverage)
                                <tr>
                                    <td class="text-capitalize">
                                        {{ $coverage['type']->name }}
                                    </td>
                                    <td class="text-center">
                                        <span class="{{ $coverage['weak'] > 0 ? 'text-danger fw-bold' : '' }}">
                                            {{ $coverage['weak'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="{{ $coverage['resistant'] > 0 ? 'text-success fw-bold' : '' }}">
                                            {{ $coverage['resistant'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        {{ $coverage['immune'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h3 class="h6 mb-3">Debilidades compartidas</h3>

                @if (count($analysis['shared_weaknesses']) > 0)
                    <div class="alert alert-warning mb-0">
                        <p class="mb-2">
                            Varios Pokémon del equipo son débiles frente a estos tipos:
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($analysis['shared_weaknesses'] as $weakness)
                                <span class="badge bg-danger">
                                    {{ ucfirst($weakness['type']->name) }}:
                                    {{ $weakness['count'] }} Pokémon
                                </span>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-success mb-0">
                        No hay debilidades compartidas entre varios Pokémon del equipo.
                    </div>
                @endif
            @else
                <div class="alert alert-info mb-0">
                    Añade algún Pokémon al equipo para ver su análisis.
                </div>
            @endif
        </div>
    </div>

    {{-- Pokémon del equipo --}}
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