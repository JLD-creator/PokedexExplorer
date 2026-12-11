
@php
    $species = $node['species'];
    $pokemon = $node['pokemon'];
    $details = $node['evolution_details'] ?? [];

    $name = ucfirst(str_replace('-', ' ', $species->name));

    $image = $pokemon
        ? (
            data_get($pokemon->sprites, 'other.official-artwork.front_default')
            ?: data_get($pokemon->sprites, 'front_default')
        )
        : null;

    $conditions = [];

    foreach ($details as $detail) {
        if (!empty($detail['item']['name'])) {
            $conditions[] = 'Usar ' . str_replace('-', ' ', $detail['item']['name']);
        }

        if (!empty($detail['trigger']['name']) && $detail['trigger']['name'] === 'trade') {
            $conditions[] = 'Intercambio';
        }

        if (!empty($detail['min_level'])) {
            $conditions[] = 'Nivel ' . $detail['min_level'];
        }

        if (!empty($detail['min_happiness'])) {
            $conditions[] = 'Amistad mínima: ' . $detail['min_happiness'];
        }

        if (!empty($detail['time_of_day'])) {
            $conditions[] = 'Momento: ' . $detail['time_of_day'];
        }

        if (!empty($detail['known_move']['name'])) {
            $conditions[] = 'Movimiento: ' . str_replace('-', ' ', $detail['known_move']['name']);
        }

        if (!empty($detail['location']['name'])) {
            $conditions[] = 'Lugar: ' . str_replace('-', ' ', $detail['location']['name']);
        }

        if (!empty($detail['held_item']['name'])) {
            $conditions[] = 'Objeto equipado: ' . str_replace('-', ' ', $detail['held_item']['name']);
        }
    }
@endphp

<div class="evolution-node">
    <div class="evolution-card">
        @if ($pokemon)
            <a href="{{ route('pokemon.show', $pokemon->slug) }}" class="evolution-card-link">
        @endif

        @if ($image)
            <img src="{{ $image }}" alt="{{ $name }}" class="evolution-image" loading="lazy">
        @else
            <div class="evolution-no-image">Imagen no disponible</div>
        @endif

        <span class="evolution-number">
            #{{ str_pad($pokemon?->pokeapi_id ?? $species->pokeapi_id, 4, '0', STR_PAD_LEFT) }}
        </span>

        <strong class="evolution-name">{{ $name }}</strong>

        @if ($pokemon)
            </a>
        @endif

        @if (count($conditions))
            <div class="evolution-conditions">
                {{ implode(' · ', array_unique($conditions)) }}
            </div>
        @endif
    </div>

    @if (count($node['children']))
        <div class="evolution-children">
            @foreach ($node['children'] as $child)
                <div class="evolution-branch">
                    <div class="evolution-arrow" aria-hidden="true">↓</div>

                    @include('pokemon.partials.evolution-node', ['node' => $child])
                </div>
            @endforeach
        </div>
    @endif
</div>
