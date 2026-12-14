
@extends('layouts.app')

@section('title', 'Mi perfil | PokedexExplorer')

@section('content')
<div class="container py-5" style="max-width: 750px;">

    <div class="mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
            ← Volver al panel
        </a>
    </div>

    <h1 class="text-light mb-2">Mi perfil</h1>
    <p class="text-secondary mb-4">
        Actualiza los datos de tu cuenta.
    </p>

    @if (session('status') === 'profile-information-updated')
     <div class="alert alert-success">
        Datos del perfil actualizados correctamente.
     </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card bg-dark border-secondary text-light">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('user-profile-information.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control bg-dark text-light border-secondary"
                        value="{{ old('name', auth()->user()->name) }}"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Correo electrónico</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control bg-dark text-light border-secondary"
                        value="{{ old('email', auth()->user()->email) }}"
                        maxlength="255"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-danger">
                    Guardar cambios
                </button>

            </form>

        </div>
    </div>

    <div class="card bg-dark border-secondary text-light mt-4">
        <div class="card-body p-4">

            <h2 class="h5 mb-3">Cambiar contraseña</h2>

            @if (session('status') === 'password-updated')
                <div class="alert alert-success">
                    Contraseña actualizada correctamente.
                </div>
            @endif

            <form method="POST" action="{{ route('user-password.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">
                        Contraseña actual
                    </label>

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="form-control bg-dark text-light border-secondary"
                        autocomplete="current-password"
                        required
                    >

                    @error('current_password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Nueva contraseña
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control bg-dark text-light border-secondary"
                        autocomplete="new-password"
                        required
                    >

                    @error('password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        Confirmar nueva contraseña
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control bg-dark text-light border-secondary"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-danger">
                    Actualizar contraseña
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
