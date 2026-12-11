```blade
@extends('layouts.app')

@section('title', 'Tipo ' . ucfirst($type->name) . ' | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('types.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Volver a tipos
        </a>
    </div>

    <div class="mb-4">
        <span class="badge type-{{ $type->name }} fs-6 mb-2">
            {{ ucfirst($type->name) }}
        </span>

        <h1 class="display-5 fw-bold">
            Tipo {{ ucfirst($type->name) }}
        </h1>

        <p class="text-secondary">
            Consulta las fortalezas, debilidades, resistencias e inmunidades
            de este tipo en cada generación.
        </p>
    </div>

    <form method="GET" class="card bg-dark border-secondary p-3 mb-5">
        <label for="generation" class="form-label">
            Generación
        </label>

        <div class="d-flex gap-2">
            <select name="generation" id="generation" class="form-select">
                @foreach ($generations as $generation)
                    <option
                        value="{{ $generation->id }}"
                        @selected($selectedGeneration == $generation->id)
                    >
                        {{ ucfirst(str_replace('-', ' ', $generation->name)) }}
                    </option>
                @endforeach
            </select>

            <button class="btn btn-primary" type="submit">
                Aplicar
            </button>
        </div>
    </form>

    @php
        $categories = [
            0 => [
                'title' => 'Sin efecto',
                'description' => 'Inmunidad',
                'class' => 'type-effect-immune',
            ],
            0.25 => [
                'title' => 'Muy poco eficaz',
                'description' => '×¼ de daño',
                'class' => 'type-effect-resistant',
            ],
            0.5 => [
                'title' => 'Poco eficaz',
                'description' => '×½ de daño',
                'class' => 'type-effect-resistant',
            ],
            1 => [
                'title' => 'Daño normal',
                'description' => '×1 de daño',
                'class' => 'type-effect-normal',
            ],
            2 => [
                'title' => 'Supereficaz',
                'description' => '×2 de daño',
                'class' => 'type-effect-strong',
            ],
            4 => [
                'title' => 'Muy supereficaz',
                'description' => '×4 de daño',
                'class' => 'type-effect-strong',
            ],
        ];
    @endphp

    <section class="mb-5">
        <h2 class="h3 fw-bold mb-3">Ataques de tipo {{ ucfirst($type->name) }}</h2>

        <p class="text-secondary">
            Tipos contra los que los movimientos de este tipo son eficaces.
        </p>

        @forelse ($offensive as $multiplier => $relations)
            @php
                $category = $categories[(float) $multiplier] ?? [
                    'title' => 'Multiplicador especial',
                    'description' => '×' . $multiplier,
                    'class' => 'type-effect-normal',
                ];
            @endphp

            <div class="card bg-dark border-secondary mb-3">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <strong>{{ $category['title'] }}</strong>
                    <span class="badge {{ $category['class'] }}">
                        {{ $category['description'] }}
                    </span>
                </div>

                <div class="card-body d-flex flex-wrap gap-2">
                    @foreach ($relations as $relation)
                        <a
                            href="{{ route('types.show', $relation->defendingType->slug) }}?generation={{ $selectedGeneration }}"
                            class="badge type-{{ $relation->defendingType->name }} text-decoration-none fs-6 p-2"
                        >
                            {{ ucfirst($relation->defendingType->name) }}
                        </a>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-secondary">No hay relaciones ofensivas disponibles.</p>
        @endforelse
    </section>

    <section class="mb-5">
        <h2 class="h3 fw-bold mb-3">Defensa del tipo {{ ucfirst($type->name) }}</h2>

        <p class="text-secondary">
            Efectividad de los ataques recibidos por un Pokémon de este tipo.
        </p>

        @forelse ($defensive as $multiplier => $relations)
            @php
                $category = $categories[(float) $multiplier] ?? [
                    'title' => 'Multiplicador especial',
                    'description' => '×' . $multiplier,
                    'class' => 'type-effect-normal',
                ];
            @endphp

            <div class="card bg-dark border-secondary mb-3">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <strong>{{ $category['title'] }}</strong>
                    <span class="badge {{ $category['class'] }}">
                        {{ $category['description'] }}
                    </span>
                </div>

                <div class="card-body d-flex flex-wrap gap-2">
                    @foreach ($relations as $relation)
                        <a
                            href="{{ route('types.show', $relation->attackingType->slug) }}?generation={{ $selectedGeneration }}"
                            class="badge type-{{ $relation->attackingType->name }} text-decoration-none fs-6 p-2"
                        >
                            {{ ucfirst($relation->attackingType->name) }}
                        </a>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-secondary">No hay relaciones defensivas disponibles.</p>
        @endforelse
    </section>

    <div class="alert alert-secondary">
        <strong>Nota:</strong> estos multiplicadores representan la efectividad
        de un único tipo. Si un Pokémon tiene dos tipos, sus multiplicadores
        se combinan multiplicándose entre sí.
    </div>

</div>
@endsection
```