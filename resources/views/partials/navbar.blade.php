<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            PokedexExplorer
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Abrir menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pokemon.index') }}">Pokédex</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('types.index') }}">Tipos</a>
                </li>
                <li class="nav-item">
    <a class="nav-link" href="{{ route('collections.public') }}">
        Explorar colecciones
    </a>
</li>

                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-danger ms-lg-2" href="{{ route('register') }}">
                            Registrarse
                        </a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Mi panel</a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link">
                            Hola, {{ auth()->user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger ms-lg-2 mt-2 mt-lg-0">
                                Cerrar sesión
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>
