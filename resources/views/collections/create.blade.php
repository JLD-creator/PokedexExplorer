
@extends('layouts.app')

@section('title', 'Crear colección | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('collections.index') }}" class="text-decoration-none text-secondary">
            ← Volver a mis colecciones
        </a>

        <h1 class="fw-bold mt-3">Crear colección</h1>

        <p class="text-secondary">
            Crea una nueva colección para organizar tus Pokémon.
        </p>
    </div>

    <div class="card bg-dark border-secondary text-light">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('collections.store') }}">
                @csrf

                <div class="mb-4">
                    <label for="name" class="form-label">
                        Nombre de la colección
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        maxlength="100"
                        required
                        placeholder="Ej. Mi equipo Pokémon"
                    >

                    @error('name')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">
                        Descripción
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="4"
                        maxlength="1000"
                        placeholder="Describe tu colección..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="is_public" class="form-label">
                        Visibilidad
                    </label>

                    <select id="is_public" name="is_public" class="form-select" required>
                        <option value="0" {{ old('is_public', '0') == '0' ? 'selected' : '' }}>
                            Privada — Solo yo puedo verla
                        </option>

                        <option value="1" {{ old('is_public') == '1' ? 'selected' : '' }}>
                            Pública — Otros usuarios pueden verla
                        </option>
                    </select>

                    @error('is_public')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-danger">
                        Crear colección
                    </button>

                    <a href="{{ route('collections.index') }}"
                       class="btn btn-outline-light">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection