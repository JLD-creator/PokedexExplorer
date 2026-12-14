
@extends('layouts.app')

@section('title', 'Crear cuenta | PokedexExplorer')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="pokemon-card">
                <div class="text-center mb-4">
                    <h1 class="fw-bold">Crear cuenta</h1>
                    <p class="text-muted-pokedex">
                        Únete a la comunidad de PokedexExplorer.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre de usuario</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            class="form-control search-pokedex"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-control search-pokedex"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                    </div>

                   <div class="mb-3">
    <label for="password" class="form-label">Contraseña</label>
    <input
        id="password"
        type="password"
        name="password"
        class="form-control search-pokedex"
        autocomplete="new-password"
        required
    >
    <small class="text-muted-pokedex">
        La contraseña debe tener al menos 8 caracteres.
    </small>
</div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            Confirmar contraseña
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control search-pokedex"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-pokedex w-100">
                        Crear cuenta
                    </button>
                </form>

                <p class="text-center mt-4 mb-0">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}">Inicia sesión</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
