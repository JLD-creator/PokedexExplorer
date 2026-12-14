
@extends('layouts.app')

@section('title', 'Editar colección | PokedexExplorer')

@section('content')
<div class="container py-5" style="max-width: 750px;">

    <div class="mb-4">
        <a href="{{ route('collections.show', $collection) }}"
           class="btn btn-outline-light btn-sm">
            ← Volver a la colección
        </a>
    </div>

    <h1 class="text-light mb-4">Editar colección</h1>

    <div class="card bg-dark border-secondary text-light">
        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('collections.update', $collection) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nombre de la colección
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control bg-dark text-light border-secondary"
                        value="{{ old('name', $collection->name) }}"
                        maxlength="100"
                        required
                    >

                    @error('name')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">
                        Descripción
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control bg-dark text-light border-secondary"
                        rows="4"
                        maxlength="1000"
                    >{{ old('description', $collection->description) }}</textarea>

                    @error('description')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="is_public" class="form-label">
                        Visibilidad de la colección
                    </label>

                    <select
                        id="is_public"
                        name="is_public"
                        class="form-select bg-dark text-light border-secondary"
                        required
                    >
                        <option value="0"
                            @selected((string) old('is_public', (int) $collection->is_public) === '0')>
                            Privada
                        </option>

                        <option value="1"
                            @selected((string) old('is_public', (int) $collection->is_public) === '1')>
                            Pública
                        </option>
                    </select>

                    @error('is_public')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror

                    <small class="text-secondary">
                        Las colecciones públicas pueden ser consultadas por otros usuarios.
                        Las privadas solo son visibles para ti.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">
                        Guardar cambios
                    </button>

                    <a href="{{ route('collections.show', $collection) }}"
                       class="btn btn-outline-light">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
