@extends('layouts.app')

@section('title', 'Mi Pokédex personal | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Mi Pokédex personal</h1>
            <p class="text-secondary mb-0">
                Registra tus capturas y sigue tu progreso como entrenador.
            </p>
        </div>

        <a href="{{ route('pokemon.index') }}" class="btn btn-outline-light mt-3 mt-md-0">
            Explorar Pokédex
        </a>
    </div>

    {{-- Progreso general --}}
    <div class="card bg-dark border-secondary text-light mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                <h2 class="h5 mb-0">Progreso general</h2>
                <strong>{{ $totalCaptured }} / {{ $totalPokemon }} Pokémon</strong>
            </div>

            <div class="progress bg-secondary" style="height: 14px;">
                <div
                    class="progress-bar bg-danger"
                    role="progressbar"
                    style="width: {{ $overallProgress }}%;"
                    aria-valuenow="{{ $overallProgress }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                ></div>
            </div>

            <p class="text-secondary small mt-2 mb-0">
                {{ $overallProgress }} % de la Pokédex completada.
            </p>
        </div>
    </div>

    {{-- Progreso por generación --}}
    <div class="card bg-dark border-secondary text-light mb-4">
        <div class="card-body">
            <h2 class="h5 mb-4">Progreso por generación</h2>

            <div class="row g-4">
                @foreach ($generationProgress as $progress)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>
                                {{ strtoupper(str_replace('generation-', 'Generación ', $progress['generation']->name)) }}
                            </strong>

                            <span class="text-secondary small">
                                {{ $progress['captured'] }} / {{ $progress['total'] }}
                            </span>
                        </div>

                        <div class="progress bg-secondary" style="height: 10px;">
                            <div
                                class="progress-bar bg-danger"
                                role="progressbar"
                                style="width: {{ $progress['percentage'] }}%;"
                            ></div>
                        </div>

                        <small class="text-secondary">
                            {{ $progress['percentage'] }} % completado
                        </small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card bg-dark border-secondary text-light mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('captures.index') }}">
                <div class="row g-3">

                    <div class="col-12 col-md-4">
                        <label for="search" class="form-label">
                            Buscar Pokémon
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control bg-dark text-light border-secondary"
                            placeholder="Nombre del Pokémon..."
                            value="{{ $search }}"
                        >
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="generation" class="form-label">
                            Generación
                        </label>

                        <select
                            name="generation"
                            id="generation"
                            class="form-select bg-dark text-light border-secondary"
                        >
                            <option value="">Todas las generaciones</option>

                            @foreach ($generations as $generation)
                                <option
                                    value="{{ $generation->id }}"
                                    @selected((string) $generationId === (string) $generation->id)
                                >
                                    {{ strtoupper(str_replace('generation-', 'Generación ', $generation->name)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="status" class="form-label">
                            Estado
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-select bg-dark text-light border-secondary"
                        >
                            <option value="captured" @selected($status === 'captured')>
                                Capturados
                            </option>

                            <option value="pending" @selected($status === 'pending')>
                                Pendientes
                            </option>
                        </select>
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-danger">
                            Aplicar filtros
                        </button>

                        <a href="{{ route('captures.index') }}" class="btn btn-outline-light">
                            Limpiar filtros
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Resultados --}}
    @if ($captures->isEmpty())

        <div class="text-center py-5">
            @if ($status === 'pending')
                <h2 class="h4 mb-3">¡No hay Pokémon pendientes!</h2>
                <p class="text-secondary">
                    Has capturado todos los Pokémon que coinciden con estos filtros.
                </p>
            @else
                <h2 class="h4 mb-3">Todavía no tienes capturas</h2>
                <p class="text-secondary">
                    Explora la Pokédex y registra los Pokémon que hayas capturado.
                </p>
            @endif

            <a href="{{ route('pokemon.index') }}" class="btn btn-danger mt-2">
                Explorar Pokémon
            </a>
        </div>

    @else

        <div class="row g-4">

            @foreach ($captures as $item)
                @php
                    $isCaptured = $status === 'captured';
                    $pokemon = $isCaptured ? $item->pokemon : $item;

                    $image = data_get($pokemon->sprites, 'other.official-artwork.front_default')
                        ?: data_get($pokemon->sprites, 'front_default');
                @endphp

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 bg-dark border-secondary text-light">

                        <a href="{{ route('pokemon.show', $pokemon) }}"
                           class="text-decoration-none">

                            <div class="p-3 text-center">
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

                        <div class="card-footer border-secondary">

                            @if ($isCaptured)
                                <div class="text-center mb-2">
                                    <span class="badge bg-success">
                                        Capturado
                                    </span>
                                </div>

                                @if ($item->captured_at)
                                    <p class="small text-secondary mb-2 text-center">
                                        Fecha:
                                        {{ $item->captured_at->format('d/m/Y') }}
                                    </p>
                                @endif

                                @if ($item->notes)
                                    <p class="small text-secondary mb-2">
                                        {{ $item->notes }}
                                    </p>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('captures.destroy', $pokemon) }}"
                                    onsubmit="return confirm('¿Quieres quitar este Pokémon de tu Pokédex personal?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                        Quitar captura
                                    </button>
                                </form>
                            @else
                                <div class="text-center">
                                    <span class="badge bg-secondary">
                                        Pendiente
                                    </span>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="mt-4">
            {{ $captures->links() }}
        </div>

    @endif

</div>
@endsection