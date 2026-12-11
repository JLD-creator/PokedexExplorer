
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PokedexExplorer')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                PokedexExplorer
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Inicio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pokemon.index') }}">Pokédex</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('types.index') }}">Tipos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="border-top border-secondary mt-5 py-4 text-center text-secondary">
        <div class="container">
            PokedexExplorer © {{ date('Y') }} · Proyecto fan independiente.
            No afiliado a Nintendo, Game Freak ni The Pokémon Company.
        </div>
    </footer>

</body>
</html>
