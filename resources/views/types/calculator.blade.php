
@extends('layouts.app')

@section('title', 'Calculadora de tipos | PokedexExplorer')

@section('content')

<div class="container py-5">

    {{-- CABECERA --}}
<div class="text-center mb-5">
    <h1 class="display-4 fw-bold">Tipos Pokémon</h1>

    <p class="text-secondary">
        Descubre las características de cada tipo y calcula
        la efectividad de los movimientos.
    </p>
</div>

{{-- CATÁLOGO DE TIPOS --}}
<section class="mb-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="h3 fw-bold mb-1">Explorar tipos</h2>
            <p class="text-secondary mb-0">
                Selecciona un tipo para consultar sus fortalezas y debilidades.
            </p>
        </div>

        <span class="badge bg-secondary fs-6">
            {{ $types->count() }} tipos
        </span>
    </div>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">

        @foreach($types as $type)

            <div class="col">
                <a
                    href="{{ route('types.show', $type->slug) }}"
                    class="type-catalog-card text-decoration-none"
                >
                    <div class="card bg-dark border-secondary h-100 type-catalog-item">
                        <div class="card-body text-center py-4">

                            <span class="badge type-{{ $type->name }} fs-6 px-3 py-2">
                                {{ ucfirst($type->name) }}
                            </span>

                            <div class="mt-3 text-secondary small">
                                Consultar tipo
                                <span aria-hidden="true">→</span>
                            </div>

                        </div>
                    </div>
                </a>
            </div>

        @endforeach

    </div>

</section>

<hr class="border-secondary my-5">

{{-- CALCULADORA --}}
<section id="calculadora">

    <div class="text-center mb-5">
        <h2 class="display-6 fw-bold">Calculadora de efectividad</h2>

        <p class="text-secondary">
            Selecciona dos Pokémon y descubre la efectividad de sus movimientos.
        </p>
    </div>

    <form method="GET" action="{{ route('types.index') }}">

        {{-- POKÉMON ATACANTE --}}
        <div class="card bg-dark border-secondary shadow-lg mb-4">
            <div class="card-body p-4">

                <h2 class="h4 mb-2">1. Pokémon atacante</h2>
                <p class="text-secondary small">
                    Busca el Pokémon que realizará el ataque.
                    Sus tipos se cargarán automáticamente.
                </p>

                <label class="form-label">Seleccionar Pokémon atacante</label>

                <select name="attacker" class="form-select pokemon-search" required>
                    <option value="">Busca y selecciona un Pokémon</option>

                    @foreach($pokemonList as $pokemon)
                        <option
                            value="{{ $pokemon->id }}"
                            @selected($selectedAttacker?->id == $pokemon->id)
                        >
                            #{{ $pokemon->pokemon_order }}
                            - {{ ucfirst($pokemon->name) }}
                        </option>
                    @endforeach
                </select>

                @if($selectedAttacker)
                    <div class="d-flex align-items-center gap-3 mt-3">
                        @if(data_get($selectedAttacker->sprites, 'front_default'))
                            <img
                                src="{{ data_get($selectedAttacker->sprites, 'front_default') }}"
                                alt="{{ $selectedAttacker->name }}"
                                width="100"
                                height="100"
                                style="object-fit: contain;"
                            >
                        @endif

                        <div>
                            <h3 class="h5 mb-2">
                                {{ ucfirst($selectedAttacker->name) }}
                            </h3>

                            <span class="text-secondary small">Tipos:</span>

                            <div class="d-flex gap-2 flex-wrap mt-1">
                                @foreach($selectedAttacker->types as $type)
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($type->name) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- MOVIMIENTO --}}
        <div class="card bg-dark border-secondary shadow-lg mb-4">
            <div class="card-body p-4">

                <h2 class="h4 mb-2">2. Movimiento utilizado</h2>

                <p class="text-secondary small">
                    Selecciona el tipo del movimiento que utilizará
                    el Pokémon atacante.
                </p>

                <label class="form-label">Tipo del movimiento</label>

                <select name="move_type" class="form-select" required>
                    <option value="">Selecciona un tipo de movimiento</option>

                    @foreach($types as $type)
                        <option
                            value="{{ $type->id }}"
                            @selected($selectedMove == $type->id)
                        >
                            {{ ucfirst($type->name) }}
                        </option>
                    @endforeach
                </select>

            </div>
        </div>

        {{-- POKÉMON DEFENSOR --}}
        <div class="card bg-dark border-secondary shadow-lg mb-4">
            <div class="card-body p-4">

                <h2 class="h4 mb-2">3. Pokémon defensor</h2>

                <p class="text-secondary small">
                    Selecciona el Pokémon que recibirá el ataque.
                    Sus tipos se cargarán automáticamente.
                </p>

                <label class="form-label">Seleccionar Pokémon defensor</label>

                <select name="defender" class="form-select pokemon-search" required>
                    <option value="">Busca y selecciona un Pokémon</option>

                    @foreach($pokemonList as $pokemon)
                        <option
                            value="{{ $pokemon->id }}"
                            @selected($selectedDefender?->id == $pokemon->id)
                        >
                            #{{ $pokemon->pokemon_order }}
                            - {{ ucfirst($pokemon->name) }}
                        </option>
                    @endforeach
                </select>

                @if($selectedDefender)
                    <div class="d-flex align-items-center gap-3 mt-3">
                        @if(data_get($selectedDefender->sprites, 'front_default'))
                            <img
                                src="{{ data_get($selectedDefender->sprites, 'front_default') }}"
                                alt="{{ $selectedDefender->name }}"
                                width="100"
                                height="100"
                                style="object-fit: contain;"
                            >
                        @endif

                        <div>
                            <h3 class="h5 mb-2">
                                {{ ucfirst($selectedDefender->name) }}
                            </h3>

                            <span class="text-secondary small">Tipos:</span>

                            <div class="d-flex gap-2 flex-wrap mt-1">
                                @foreach($selectedDefender->types as $type)
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($type->name) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- GENERACIÓN --}}
        <div class="card bg-dark border-secondary shadow-lg mb-4">
            <div class="card-body p-4">

                <h2 class="h4 mb-2">4. Generación</h2>

                <p class="text-secondary small">
                    Selecciona la generación cuyas reglas de efectividad
                    quieres utilizar.
                </p>

                <select name="generation" class="form-select" required>
                    @foreach($generations as $generation)
                        <option
                            value="{{ $generation->id }}"
                            @selected($selectedGeneration == $generation->id)
                        >
                            {{ strtoupper(str_replace('-', ' ', $generation->name)) }}
                        </option>
                    @endforeach
                </select>

            </div>
        </div>

        <div class="text-center mb-5">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                Calcular efectividad
            </button>
        </div>

    </form>

    {{-- RESULTADOS --}}
    @if($hasResult)

        <div class="card bg-dark border-secondary shadow-lg">
            <div class="card-body p-4 text-center">

                <h2 class="h3 mb-4">Resultado del combate</h2>

                @if($result === null)

                    <p class="text-warning">
                        No se ha podido calcular la efectividad.
                        Comprueba que ambos Pokémon tengan tipos registrados
                        y que existan datos para esa generación.
                    </p>

                @else

                    <div class="row g-4">

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">
                                Efectividad del movimiento
                            </p>
                            <div class="fs-2 fw-bold text-info">
                                ×{{ number_format($result, 2) }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Bonus STAB</p>
                            <div class="fs-2 fw-bold text-warning">
                                ×{{ number_format($stab, 2) }}
                            </div>
                            <p class="text-light mt-2 mb-0">
                                {{ $stab > 1
                                    ? 'El movimiento coincide con un tipo del atacante.'
                                    : 'El movimiento no coincide con los tipos del atacante.'
                                }}
                            </p>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">
                                Multiplicador final
                            </p>
                            <div class="display-5 fw-bold
                                {{ $finalMultiplier == 0 ? 'text-secondary' : ($finalMultiplier > 1 ? 'text-success' : ($finalMultiplier < 1 ? 'text-info' : 'text-light')) }}">
                                ×{{ rtrim(rtrim(number_format($finalMultiplier, 2, '.', ''), '0'), '.') }}
                            </div>
                        </div>

                    </div>

                    <hr class="border-secondary my-4">

                    <p class="fs-5 fw-semibold mb-0">
                        @if($result == 0)
                            El movimiento no tiene efecto.
                        @elseif($finalMultiplier > 1)
                            El multiplicador final aumenta el daño.
                        @elseif($finalMultiplier < 1)
                            El multiplicador final reduce el daño.
                        @else
                            El multiplicador final es neutro.
                        @endif
                    </p>

                    <p class="text-secondary small mt-3 mb-0">
                        El resultado muestra los multiplicadores de efectividad
                        y STAB, no el daño exacto en puntos de salud.
                    </p>

                @endif

            </div>
        </div>

    @endif

    {{-- RESUMEN DEFENSIVO --}}
    @if($defensiveSummary !== null)

        <div class="card bg-dark border-secondary shadow-lg mt-4">
            <div class="card-body p-4">

                <h2 class="h3 text-center mb-2">
                    Resumen defensivo
                </h2>

                <p class="text-secondary text-center mb-4">
                    Efectividad de los ataques contra
                    {{ $selectedDefender->name }}
                    según sus tipos y la generación seleccionada.
                </p>

                @php
                    $defensiveGroups = [
                        'weaknesses' => [
                            'title' => 'Debilidades',
                            'description' => 'Ataques que hacen más daño.',
                            'color' => 'text-danger',
                        ],
                        'resistances' => [
                            'title' => 'Resistencias',
                            'description' => 'Ataques que hacen menos daño.',
                            'color' => 'text-info',
                        ],
                        'immunities' => [
                            'title' => 'Inmunidades',
                            'description' => 'Ataques que no hacen daño.',
                            'color' => 'text-secondary',
                        ],
                        'normal' => [
                            'title' => 'Daño normal',
                            'description' => 'Ataques con efectividad neutra.',
                            'color' => 'text-light',
                        ],
                    ];
                @endphp

                <div class="row g-4">

                    @foreach($defensiveGroups as $key => $group)

                        <div class="col-md-6">

                            <div class="border border-secondary rounded p-3 h-100">

                                <h3 class="h5 {{ $group['color'] }} mb-1">
                                    {{ $group['title'] }}
                                </h3>

                                <p class="text-secondary small mb-3">
                                    {{ $group['description'] }}
                                </p>

                                @if(count($defensiveSummary[$key]) > 0)

                                    <div class="d-flex flex-wrap gap-2">

                                        @foreach($defensiveSummary[$key] as $entry)

                                            <span class="badge bg-secondary fs-6">
                                                {{ ucfirst($entry['type']->name) }}
                                                ·
                                                ×{{ rtrim(rtrim(number_format($entry['multiplier'], 2, '.', ''), '0'), '.') }}
                                            </span>

                                        @endforeach

                                    </div>

                                @else

                                    <p class="text-secondary small mb-0">
                                        No hay tipos en esta categoría.
                                    </p>

                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>
        </div>

    @endif

</section>

</div>

@endsection
