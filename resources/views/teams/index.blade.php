@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Mis equipos Pokémon</h1>
            <p class="text-muted mb-0">Organiza tus equipos y reúne hasta 6 Pokémon en cada uno.</p>
        </div>

        <a href="{{ route('teams.create') }}" class="btn btn-primary">
            Crear equipo
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($teams->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <h2 class="h5">Todavía no tienes equipos</h2>
                <p class="text-muted">Crea tu primer equipo y empieza a añadir Pokémon.</p>

                <a href="{{ route('teams.create') }}" class="btn btn-primary">
                    Crear mi primer equipo
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($teams as $team)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h2 class="h5">{{ $team->name }}</h2>

                            <p class="text-muted">
                                {{ $team->description ?: 'Sin descripción.' }}
                            </p>

                            <span class="badge bg-secondary">
                                {{ $team->pokemons_count }} / 6 Pokémon
                            </span>
                        </div>

                        <div class="card-footer bg-transparent d-flex flex-wrap gap-2">
                            <a href="{{ route('teams.show', $team) }}" class="btn btn-primary btn-sm">
                                Ver equipo
                            </a>

                            <a href="{{ route('teams.edit', $team) }}" class="btn btn-outline-secondary btn-sm">
                                Editar
                            </a>

                            <form
                                action="{{ route('teams.destroy', $team) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que quieres eliminar este equipo?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $teams->links() }}
        </div>
    @endif

</div>
@endsection