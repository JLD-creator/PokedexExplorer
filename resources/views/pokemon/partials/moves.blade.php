
@if ($moves->isNotEmpty())
    <section class="pokemon-detail-panel mt-5">
        <h2 class="pokemon-section-title mb-4">Movimientos</h2>

        <p class="text-muted-pokedex mb-4">
            Movimientos que puede aprender este Pokémon,
            agrupados según el método de aprendizaje.
        </p>

        @foreach ($moves as $method => $methodMoves)
            <div class="mb-5">

                <h3 class="h5 mb-3">
                    {{ $moveMethodLabels[$method] ?? ucfirst($method) }}

                    <span class="text-muted">
                        ({{ $methodMoves->total() }})
                    </span>
                </h3>

                @if ($methodMoves->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Movimiento</th>
                                    <th>Tipo</th>
                                    <th>Categoría</th>
                                    <th>Potencia</th>
                                    <th>Precisión</th>
                                    <th>PP</th>
                                    <th>Nivel</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($methodMoves as $move)
                                    <tr>
                                        <td>
                                            {{ ucfirst(str_replace('-', ' ', $move->name)) }}
                                        </td>

                                        <td>
                                            {{ $move->type?->name
                                                ? ucfirst($move->type->name)
                                                : '—' }}
                                        </td>

                                        <td>
                                            {{ $moveCategoryLabels[$move->damage_class] ?? '—' }}
                                        </td>

                                        <td>{{ $move->power ?? '—' }}</td>

                                        <td>
                                            {{ $move->accuracy !== null
                                                ? $move->accuracy . '%'
                                                : '—' }}
                                        </td>

                                        <td>{{ $move->pp ?? '—' }}</td>

                                        <td>
                                            {{ $move->learned_levels->isNotEmpty()
                                                ? $move->learned_levels->implode(', ')
                                                : '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($methodMoves->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $methodMoves->links() }}
                        </div>
                    @endif

                    <p class="text-muted-pokedex small mt-2">
                        Mostrando {{ $methodMoves->firstItem() }}
                        a {{ $methodMoves->lastItem() }}
                        de {{ $methodMoves->total() }} movimientos.
                    </p>
                @endif

            </div>
        @endforeach
    </section>
@else
    <section class="pokemon-detail-panel mt-5">
        <h2 class="pokemon-section-title mb-3">Movimientos</h2>

        <p class="text-muted-pokedex">
            No hay movimientos disponibles para este Pokémon.
        </p>
    </section>
@endif
