<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Tienda')</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        header, footer { padding: .75rem 0; }
        .container { max-width: 980px; margin: 0 auto; }
    </style>
</head>
<body>
<header class="container">
<header class="container">
    <nav>
        <ul>
            <li><strong>Tienda</strong></li>
        </ul>
        <ul>
            <li><a href="{{ route('productos.index') }}">Productos</a></li>
        </ul>
    </nav>
</header>

</header>

<main class="container">
    <h1 class="h2">@yield('heading','Catálogo')</h1>
    @yield('content')
</main>

<footer class="container">
    <small>© {{ date('Y') }} — Tienda David Alcaraz</small>
</footer>
</body>
</html>
