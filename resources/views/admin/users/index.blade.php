
@extends('layouts.app')

@section('title', 'Gestión de usuarios | PokedexExplorer')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Gestión de usuarios</h1>
            <p class="text-muted-pokedex">
                Consulta las cuentas registradas en PokedexExplorer.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light">
            Volver al panel
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card bg-dark border-secondary text-light">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo electrónico</th>
                            <th>Rol</th>
                            @if (auth()->user()->isOwner())
                                <th>Acciones</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->role === 'owner')
                                        <span class="badge bg-danger">OWNER</span>
                                    @elseif ($user->role === 'admin')
                                        <span class="badge bg-warning text-dark">ADMIN</span>
                                    @else
                                        <span class="badge bg-secondary">USER</span>
                                    @endif
                                </td>

                                @if (auth()->user()->isOwner())
                                    <td>
                                        @if (!$user->isOwner() && !auth()->user()->is($user))
                                            <form action="{{ route('admin.users.update-role', $user) }}"
                                                  method="POST"
                                                  class="d-flex gap-2">
                                                @csrf
                                                @method('PATCH')

                                                <select name="role" class="form-select form-select-sm">
                                                    <option value="user"
                                                        @selected($user->role === 'user')>
                                                        Usuario
                                                    </option>
                                                    <option value="admin"
                                                        @selected($user->role === 'admin')>
                                                        Administrador
                                                    </option>
                                                </select>

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Guardar
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-secondary">Protegido</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
