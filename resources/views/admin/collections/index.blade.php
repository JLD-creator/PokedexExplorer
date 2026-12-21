
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-5">
        <p class="text-uppercase text-danger fw-bold mb-2">
            Panel de administración
        </p>

        <h1 class="display-5 fw-bold">Moderación de colecciones</h1>

        <p class="text-muted-pokedex">
            Consulta y modera las colecciones de los usuarios.
        </p>
    </div>

    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light">
            Volver al panel
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($collections->isEmpty())
        <div class="pokemon-filters text-center">
            <p class="mb-0 text-muted-pokedex">
                No hay colecciones para mostrar.
            </p>
        </div>
    @else
        <div class="table-responsive pokemon-filters">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Propietario</th>
                        <th>Pokémon</th>
                        <th>Visibilidad</th>
                        <th>Moderación</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($collections as $collection)
                        <tr>
                            <td>
                                <strong>{{ $collection->name }}</strong>
                            </td>

                            <td>
                                {{ $collection->user->name }}
                            </td>

                            <td>
                                {{ $collection->pokemons_count }}
                            </td>

                            <td>
                                @if (!$collection->is_public)
                                    <span class="badge bg-secondary">Privada</span>
                                @elseif ($collection->is_hidden)
                                    <span class="badge bg-danger">Oculta</span>
                                @else
                                    <span class="badge bg-success">Pública</span>
                                @endif
                            </td>

                            <td>
                                @if ($collection->is_public && !$collection->is_hidden)
                                    <form
                                        method="POST"
                                        action="{{ route('admin.collections.hide', $collection) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('¿Quieres ocultar esta colección?')"
                                        >
                                            Ocultar
                                        </button>
                                    </form>
                                @elseif ($collection->is_public && $collection->is_hidden)
                                    <form
                                        method="POST"
                                        action="{{ route('admin.collections.restore', $collection) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-success"
                                        >
                                            Restaurar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted-pokedex">
                                        Sin acciones
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $collections->links() }}
        </div>
    @endif

</div>
@endsection