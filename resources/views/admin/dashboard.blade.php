
@extends('layouts.app')

@section('title', 'Administración | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="mb-5">
        <h1 class="fw-bold">
            Panel de administración
        </h1>

        <p class="text-muted-pokedex">
            Bienvenido, {{ auth()->user()->name }}.
            Gestiona PokedexExplorer desde aquí.
        </p>

        <span class="badge bg-danger">
            {{ strtoupper(auth()->user()->role) }}
        </span>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-lg-4">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body">
                    <h2 class="h5">Usuarios registrados</h2>
                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['users'] }}
                    </p>
                    <p class="text-secondary mb-0">
                        Cuentas existentes en la plataforma.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body">
                    <h2 class="h5">Pokémon</h2>
                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['pokemon'] }}
                    </p>
                    <p class="text-secondary mb-0">
                        Pokémon disponibles en el catálogo.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body">
                    <h2 class="h5">Colecciones</h2>
                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['collections'] }}
                    </p>
                    <p class="text-secondary mb-0">
                        Colecciones creadas por los usuarios.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body">
                    <h2 class="h5">Equipos Pokémon</h2>
                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['teams'] }}
                    </p>
                    <p class="text-secondary mb-0">
                        Equipos creados en la plataforma.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body">
                    <h2 class="h5">Administradores</h2>
                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['admins'] }}
                    </p>
                    <p class="text-secondary mb-0">
                        Propietarios y administradores.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="pokemon-card mt-5">
        <h4 class="mb-3">Tu cuenta administrativa</h4>

        <p class="mb-2">
            <strong>Nombre:</strong>
            {{ auth()->user()->name }}
        </p>

        <p class="mb-0">
            <strong>Rol:</strong>
            {{ auth()->user()->role }}
        </p>
    </div>

    <div class="mt-4 d-flex flex-wrap gap-2">

    @if (auth()->user()->isOwner())
        <a
            href="{{ route('admin.activity-logs.index') }}"
            class="btn btn-pokedex"
        >
            Historial de actividad
        </a>
    @endif

    <a href="{{ route('dashboard') }}" class="btn btn-outline-light">
        Volver a mi panel personal
    </a>

</div>

</div>
@endsection