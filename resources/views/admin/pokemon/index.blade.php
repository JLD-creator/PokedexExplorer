
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Gestión de Pokémon</h1>
            <p class="text-muted mb-0">Consulta y edita los Pokémon del catálogo.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            Volver al panel
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.pokemon.index') }}" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Buscar por nombre o número de Pokédex..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-primary">
                Buscar
            </button>

            @if (request('search'))
                <a href="{{ route('admin.pokemon.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>N.º Pokédex</th>
                        <th>Nombre</th>
                        <th>Generación</th>
                        <th>Especie</th>
                        <th>Forma</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pokemon as $item)
                        <tr>
                            <td>{{ $item->pokeapi_id }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->generation?->name ?? '—' }}</td>
                            <td>{{ $item->species?->name ?? '—' }}</td>
                            <td>{{ $item->form_name ?? '—' }}</td>
                            <td class="text-end">
                                <a
                                    href="{{ route('admin.pokemon.edit', $item) }}"
                                    class="btn btn-sm btn-primary"
                                >
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No se encontraron Pokémon.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $pokemon->links() }}
    </div>

    <p class="text-muted small mt-3">
        Total de Pokémon encontrados: {{ $pokemon->total() }}
    </p>
</div>
@endsection