
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-5">
        <p class="text-uppercase text-danger fw-bold mb-2">
            Panel de administración
        </p>

        <h1 class="display-5 fw-bold">Historial de actividad</h1>

        <p class="text-muted-pokedex">
            Registro de las acciones realizadas por los administradores.
        </p>
    </div>

    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light">
            Volver al panel
        </a>
    </div>

    @if ($logs->isEmpty())
        <div class="pokemon-filters text-center">
            <p class="mb-0 text-muted-pokedex">
                Todavía no hay actividad administrativa registrada.
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Administrador</th>
                        <th>Acción</th>
                        <th>Elemento afectado</th>
                        <th>Detalles</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>

                            <td>
                                {{ $log->user?->name ?? 'Usuario eliminado' }}
                            </td>

                            <td>
                                @switch($log->action)
                                    @case('user.role_updated')
                                        Cambio de rol
                                        @break
                                    @case('pokemon.updated')
                                        Edición de Pokémon
                                        @break
                                    @case('collection.hidden')
                                        Colección ocultada
                                        @break
                                    @case('collection.restored')
                                        Colección restaurada
                                        @break
                                    @default
                                        {{ $log->action }}
                                @endswitch
                            </td>

                            <td>
                                {{ class_basename($log->subject_type ?? 'Sin tipo') }}
                                #{{ $log->subject_id ?? '-' }}
                            </td>

                            <td>
                                <details>
                                    <summary class="text-danger fw-bold" style="cursor: pointer;">
                                        Ver detalles
                                    </summary>

                                    <div class="mt-3" style="min-width: 250px;">
                                        <p>
                                            <strong>Descripción:</strong>
                                            {{ $log->description ?? 'Sin descripción' }}
                                        </p>

                                        <div class="mb-3">
                                            <strong>Valores anteriores</strong>
                                            <pre class="text-light mt-2 p-2 bg-dark border border-secondary rounded" style="white-space: pre-wrap;">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </div>

                                        <div class="mb-3">
                                            <strong>Valores nuevos</strong>
                                            <pre class="text-light mt-2 p-2 bg-dark border border-secondary rounded" style="white-space: pre-wrap;">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </div>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    @endif

</div>
@endsection