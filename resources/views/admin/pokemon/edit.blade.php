
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-5">
        <p class="text-uppercase text-danger fw-bold mb-2">
            Panel de administración
        </p>

        <h1 class="display-5 fw-bold">Editar Pokémon</h1>

        <p class="text-muted-pokedex">
            Modifica los datos del Pokémon #{{ $pokemon->pokeapi_id }}.
        </p>
    </div>

    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.pokemon.index') }}" class="btn btn-outline-light">
            Volver al catálogo
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Hay errores en el formulario:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pokemon-filters">

        <form method="POST" action="{{ route('admin.pokemon.update', $pokemon) }}">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label class="form-label">Número de Pokédex</label>
                <input
                    type="text"
                    class="form-control search-pokedex"
                    value="{{ $pokemon->pokeapi_id }}"
                    disabled
                >
                <div class="form-text text-muted-pokedex">
                    Este identificador no se puede modificar.
                </div>
            </div>

            <div class="mb-4">
                <label for="name" class="form-label">Nombre</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control search-pokedex"
                    value="{{ old('name', $pokemon->name) }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="slug" class="form-label">Slug</label>
                <input
                    type="text"
                    id="slug"
                    name="slug"
                    class="form-control search-pokedex"
                    value="{{ old('slug', $pokemon->slug) }}"
                    required
                >
                <div class="form-text text-muted-pokedex">
                    Se utiliza en la dirección URL del Pokémon.
                </div>
            </div>

            <div class="mb-4">
                <label for="generation_id" class="form-label">Generación</label>
                <select
                    id="generation_id"
                    name="generation_id"
                    class="form-select search-pokedex"
                >
                    <option value="">Sin generación</option>

                    @foreach ($generations as $generation)
                        <option
                            value="{{ $generation->id }}"
                            @selected(old('generation_id', $pokemon->generation_id) == $generation->id)
                        >
                            {{ $generation->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="species_id" class="form-label">Especie</label>
                <select
                    id="species_id"
                    name="species_id"
                    class="form-select search-pokedex"
                >
                    <option value="">Sin especie</option>

                    @foreach ($species as $specie)
                        <option
                            value="{{ $specie->id }}"
                            @selected(old('species_id', $pokemon->species_id) == $specie->id)
                        >
                            {{ $specie->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="form_name" class="form-label">Nombre de forma</label>
                <input
                    type="text"
                    id="form_name"
                    name="form_name"
                    class="form-control search-pokedex"
                    value="{{ old('form_name', $pokemon->form_name) }}"
                >
                <div class="form-text text-muted-pokedex">
                    Déjalo vacío si el Pokémon no tiene una forma específica.
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-pokedex">
                    Guardar cambios
                </button>

                <a href="{{ route('admin.pokemon.index') }}" class="btn btn-outline-light">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection