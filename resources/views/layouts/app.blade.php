
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PokedexExplorer')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.navbar')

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