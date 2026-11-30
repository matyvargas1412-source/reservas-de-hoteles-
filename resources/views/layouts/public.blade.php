<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17382f">
    <title>@yield('title', 'Encuentra tu lugar') · Nido</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}"><link rel="stylesheet" href="{{ asset('css/room-images.css') }}"><link rel="stylesheet" href="{{ asset('css/nido-hero.css') }}">
</head>
<body class="public-body">
    <header class="public-header">
        <a class="public-brand" href="{{ route('home') }}"><span class="public-brand-symbol">N</span><span><b>NIDO</b><small>HOTELES CON ALMA</small></span></a>
        <nav class="public-nav" id="public-nav"><a href="{{ route('public.hoteles.index') }}">Hoteles</a><a href="{{ route('home') }}#buscar">Buscar estancia</a><a href="{{ route('public.animacion') }}">Animación</a></nav>
        @if(auth()->check() && auth()->user()->is_active && auth()->user()->isAdmin())
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="staff-link" type="submit">Volver a iniciar sesión <span>↗</span></button></form>
        @else
            <a class="staff-link" href="{{ route('login') }}">Acceso administrador <span>↗</span></a>
        @endif
        <button class="public-menu" type="button" aria-label="Abrir menú" aria-controls="public-nav" aria-expanded="false">☰</button>
    </header>
    <main>@yield('content')</main>
    <footer class="public-footer">
        <a class="public-brand footer-brand" href="{{ route('home') }}"><span class="public-brand-symbol">N</span><span><b>NIDO</b><small>HOTELES CON ALMA</small></span></a>
        <span>Hospitalidad cercana, en La Paz, Bolivia.</span><span>© {{ date('Y') }} Nido Hoteles</span>
    </footer>
    <script src="{{ asset('js/public.js') }}" defer></script>
</body>
</html>
