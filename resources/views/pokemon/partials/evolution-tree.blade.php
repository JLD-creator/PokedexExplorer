
@if (!empty($evolutionTree))
    <div class="evolution-tree">
        @foreach ($evolutionTree as $root)
            @include('pokemon.partials.evolution-node', [
                'node' => $root
            ])
        @endforeach
    </div>
@endif
