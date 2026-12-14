<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PokedexExplorer | Tu enciclopedia Pokémon</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-pokedex">
    <div class="container">
        <a class="brand-pokedex fs-3" href="/">
            POKEDEX<span>EXPLORER</span>
        </a>

        <button class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link text-white" href="/">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="/pokedex">Pokédex</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="/tipos">Tipos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="/movimientos">Movimientos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="/evoluciones">Evoluciones</a>
                </li>
            </ul>
@guest
    <div class="d-flex gap-2 ms-lg-3 mt-3 mt-lg-0">
        <a href="{{ route('login') }}" class="btn btn-outline-light">
            Iniciar sesión
        </a>

        <a href="{{ route('register') }}" class="btn btn-pokedex">
            Registrarse
        </a>
    </div>
@endguest

@auth
    <div class="d-flex align-items-center gap-3 ms-lg-3 mt-3 mt-lg-0">
        <span class="text-white">
            Hola, {{ auth()->user()->name }}
        </span>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light">
             Mi panel
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-pokedex">
                Cerrar sesión
            </button>
        </form>
    </div>
@endauth

        </div>
    </div>
</nav>

<main>

    <section class="hero-pokedex">
        <div class="container text-center">

            <span class="badge bg-danger mb-3">
                ENCICLOPEDIA POKÉMON
            </span>

            <h1 class="display-3 fw-bold mb-4">
                Explora el universo
                <span class="text-danger">Pokémon</span>
            </h1>

            <p class="lead text-muted-pokedex mb-5">
                Descubre Pokémon, evoluciones, habilidades,
                movimientos y estrategias de combate.
            </p>

            <div class="row justify-content-center">
                <div class="col-lg-7">

                    <form action="/pokedex" method="GET">
                        <div class="input-group input-group-lg">
                            <input
                                type="search"
                                name="search"
                                class="form-control search-pokedex"
                                placeholder="Busca un Pokémon por nombre o número..."
                            >

                            <button class="btn btn-pokedex" type="submit">
                                Buscar
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <a href="/pokedex" class="btn btn-pokedex mt-4">
                Explorar Pokédex
            </a>

        </div>
    </section>

    <section class="container py-5">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Explora la enciclopedia</h2>
            <p class="text-muted-pokedex">
                Toda la información que necesitas para conocer el mundo Pokémon.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="pokemon-card h-100">
                    <div class="fs-1 mb-3">📖</div>
                    <h4>Pokédex</h4>
                    <p class="text-muted-pokedex">
                        Consulta información, estadísticas y características
                        de todos los Pokémon.
                    </p>
                    <a href="/pokedex" class="btn btn-outline-danger">
                        Explorar
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="pokemon-card h-100">
                    <div class="fs-1 mb-3">🔄</div>
                    <h4>Evoluciones</h4>
                    <p class="text-muted-pokedex">
                        Descubre las cadenas evolutivas y sus condiciones.
                    </p>
                    <a href="/evoluciones" class="btn btn-outline-danger">
                        Explorar
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="pokemon-card h-100">
                    <div class="fs-1 mb-3">⚔️</div>
                    <h4>Movimientos</h4>
                    <p class="text-muted-pokedex">
                        Investiga movimientos, potencia, precisión y efectos.
                    </p>
                    <a href="/movimientos" class="btn btn-outline-danger">
                        Explorar
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="pokemon-card h-100">
                    <div class="fs-1 mb-3">🔥</div>
                    <h4>Tipos</h4>
                    <p class="text-muted-pokedex">
                        Consulta ventajas, resistencias e inmunidades.
                    </p>
                    <a href="/tipos" class="btn btn-outline-danger">
                        Explorar
                    </a>
                </div>
            </div>

        </div>
    </section>

</main>

<footer class="py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1">PokedexExplorer</p>
        <small>
            Proyecto independiente de consulta y aprendizaje Pokémon.
            No está afiliado a Nintendo, Game Freak ni The Pokémon Company.
        </small>
    </div>
</footer>
</body>
</html>