@extends('layouts.app')

@section('title', 'Mi panel | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="mb-5">
        <h1 class="fw-bold">
            ¡Bienvenido, {{ auth()->user()->name }}!
        </h1>

        <p class="text-muted-pokedex">
            Este es tu espacio personal en PokedexExplorer.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-lg-3">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5 card-title">Mis favoritos</h2>

                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['favorites'] }}
                    </p>

                    <p class="text-secondary">
                        Pokémon guardados en favoritos.
                    </p>

                    <a href="{{ route('favorites.index') }}" class="btn btn-danger mt-auto">
                        Ver mis favoritos
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5 card-title">Mis colecciones</h2>

                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['collections'] }}
                    </p>

                    <p class="text-secondary">
                        Colecciones creadas por ti.
                    </p>

                    <a href="{{ route('collections.index') }}" class="btn btn-danger mt-auto">
                        Ver mis colecciones
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5 card-title">Mis equipos Pokémon</h2>

                    <p class="display-5 fw-bold text-danger">
                        {{ $stats['teams'] }}
                    </p>

                    <p class="text-secondary">
                        Equipos creados por ti.
                    </p>

                    <a href="{{ route('teams.index') }}" class="btn btn-danger mt-auto">
                        Ver mis equipos
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card bg-dark border-secondary text-light h-100">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5 card-title">Mi perfil</h2>

                    <p class="text-secondary">
                        Consulta y actualiza tus datos personales.
                    </p>

                    <a href="{{ route('profile.edit') }}" class="btn btn-danger mt-auto">
                        Editar mi perfil
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="pokemon-card mt-5">
        <h4 class="mb-3">Tu cuenta</h4>

        <p class="mb-2">
            <strong>Nombre:</strong>
            {{ auth()->user()->name }}
        </p>

        <p class="mb-0">
            <strong>Correo electrónico:</strong>
            {{ auth()->user()->email }}
        </p>
    </div>

</div>
@endsection