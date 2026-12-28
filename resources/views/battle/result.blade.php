
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="h2 mb-1">Resultado del combate</h1>
            <p class="text-muted mb-0">
                Generación {{ $generation->pokeapi_id }} ·
                {{ $turns }} {{ $turns === 1 ? 'turno' : 'turnos' }}
            </p>
        </div>

        <a href="{{ route('battle.index') }}" class="btn btn-primary">
            Nuevo combate
        </a>
    </div>

    {{-- Resultado --}}
    <div class="card bg-dark text-light border-secondary mb-4">
        <div class="card-body text-center py-4">
            @if($winner)
                <div class="text-success mb-2">
                    <span class="fs-1">🏆</span>
                </div>
                <h2 class="h3 text-success">
                    ¡{{ $winner->name }} gana el combate!
                </h2>
            @else
                <h2 class="h3 text-warning">
                    Combate sin ganador
                </h2>
                <p class="text-muted mb-0">
                    Se ha alcanzado el límite de turnos.
                </p>
            @endif
        </div>
    </div>

    {{-- Pokémon y puntos de salud --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary h-100">
                <div class="card-body">
                    <h3 class="h4 mb-3">{{ $pokemon1->name }}</h3>

                    @if($winner && $winner->id === $pokemon1->id)
                        <span class="badge bg-success mb-3">Ganador</span>
                    @elseif($hp1 <= 0)
                        <span class="badge bg-danger mb-3">Debilitado</span>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span>PS restantes</span>
                        <strong>{{ $hp1 }} / {{ $maxHp1 }}</strong>
                    </div>

                    <div class="progress mb-3" style="height: 18px;">
                        <div
                            class="progress-bar {{ $hp1 > 0 ? 'bg-success' : 'bg-danger' }}"
                            role="progressbar"
                            style="width: {{ max(0, min(100, ($hp1 / $maxHp1) * 100)) }}%"
                            aria-valuenow="{{ $hp1 }}"
                            aria-valuemin="0"
                            aria-valuemax="{{ $maxHp1 }}"
                        ></div>
                    </div>

                    <div class="row text-center g-2">
                        <div class="col-4">
                            <small class="text-muted">Ataque</small>
                            <div>{{ $stats1['attack'] }}</div>
                        </div>
                        <div class="col-4">
                            <small class="text-muted">Defensa</small>
                            <div>{{ $stats1['defense'] }}</div>
                        </div>
                        <div class="col-4">
                            <small class="text-muted">Velocidad</small>
                            <div>{{ $stats1['speed'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary h-100">
                <div class="card-body">
                    <h3 class="h4 mb-3">{{ $pokemon2->name }}</h3>

                    @if($winner && $winner->id === $pokemon2->id)
                        <span class="badge bg-success mb-3">Ganador</span>
                    @elseif($hp2 <= 0)
                        <span class="badge bg-danger mb-3">Debilitado</span>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span>PS restantes</span>
                        <strong>{{ $hp2 }} / {{ $maxHp2 }}</strong>
                    </div>

                    <div class="progress mb-3" style="height: 18px;">
                        <div
                            class="progress-bar {{ $hp2 > 0 ? 'bg-success' : 'bg-danger' }}"
                            role="progressbar"
                            style="width: {{ max(0, min(100, ($hp2 / $maxHp2) * 100)) }}%"
                            aria-valuenow="{{ $hp2 }}"
                            aria-valuemin="0"
                            aria-valuemax="{{ $maxHp2 }}"
                        ></div>
                    </div>

                    <div class="row text-center g-2">
                        <div class="col-4">
                            <small class="text-muted">Ataque</small>
                            <div>{{ $stats2['attack'] }}</div>
                        </div>
                        <div class="col-4">
                            <small class="text-muted">Defensa</small>
                            <div>{{ $stats2['defense'] }}</div>
                        </div>
                        <div class="col-4">
                            <small class="text-muted">Velocidad</small>
                            <div>{{ $stats2['speed'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Registro de turnos --}}
    <div class="card bg-dark text-light border-secondary">
        <div class="card-header border-secondary">
            <h2 class="h4 mb-0">Registro del combate</h2>
        </div>

        <div class="card-body">
            @forelse($turnLog as $entry)
                <div class="border-bottom border-secondary py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <strong>
                            Turno {{ $entry['turn'] }} ·
                            {{ $entry['attacker'] }}
                        </strong>

                        @if(!$entry['hit'])
                            <span class="badge bg-warning text-dark">
                                Falló
                            </span>
                        @elseif($entry['effectiveness'] == 0)
                            <span class="badge bg-secondary">
                                Sin efecto
                            </span>
                        @elseif($entry['effectiveness'] > 1)
                            <span class="badge bg-success">
                                Supereficaz
                            </span>
                        @elseif($entry['effectiveness'] < 1)
                            <span class="badge bg-warning text-dark">
                                Poco eficaz
                            </span>
                        @else
                            <span class="badge bg-primary">
                                Daño normal
                            </span>
                        @endif
                    </div>

                    <p class="mb-1">{{ $entry['message'] }}</p>

                    @if($entry['hit'] && $entry['damage'] > 0)
                        <div class="small text-muted">
                            Daño: {{ $entry['damage'] }} ·
                            PS restantes de {{ $entry['defender'] }}:
                            {{ $entry['remaining_hp'] }} / {{ $entry['max_hp'] }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-muted mb-0">
                    No hay movimientos registrados.
                </p>
            @endforelse
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('battle.index') }}" class="btn btn-primary">
            Volver al simulador
        </a>
    </div>

</div>
@endsection