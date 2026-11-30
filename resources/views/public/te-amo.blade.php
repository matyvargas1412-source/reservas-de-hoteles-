<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090b14">
    <title>Te amo · Nido</title>
    <link rel="stylesheet" href="{{ asset('css/te-amo.css') }}">
    <script src="{{ asset('js/te-amo.js') }}" defer></script>
</head>
<body>
    <canvas id="canvas" aria-label="Animación de lluvia de texto Te amo"></canvas>
    <header class="page-header">
        <a href="{{ route('home') }}">← Volver a Nido</a>
        <button id="toggle-panel" type="button" aria-controls="control-panel" aria-expanded="true">Ocultar controles</button>
    </header>
    <main>
        <section class="intro" aria-label="Animación Te amo">
            <p>Un detalle para ti</p>
            <h1>TE AMO</h1>
            <span>Haz clic o toca la pantalla</span>
        </section>
        <aside class="control-panel" id="control-panel" aria-label="Controles de animación">
            <h2>Personaliza los colores</h2>
            <label>Color 1 <input id="color1" type="color" value="#ff4d6d"></label>
            <label>Color 2 <input id="color2" type="color" value="#ff99aa"></label>
            <label>Color 3 <input id="color3" type="color" value="#ff1a66"></label>
            <label class="check-control"><input id="multiColor" type="checkbox" checked> Cambiar colores automáticamente</label>
            <label class="speed-control">Velocidad <input id="speedRange" type="range" min="0.2" max="3" step="0.1" value="1"></label>
        </aside>
    </main>
</body>
</html>
