<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17382f"><title>@yield('title', 'Panel') · Nido Hotel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}"><link rel="stylesheet" href="{{ asset('css/room-images.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-icon">N</span><span><b>NIDO</b><small>HOTEL MANAGEMENT</small></span></a>
        <div class="property"><span class="property-icon">⌂</span><span><b>Panel de gestión</b><small>Operación hotelera</small></span><span class="property-arrow">⌄</span></div>
        <div class="nav-caption">MENÚ PRINCIPAL</div>
        <nav class="navigation">
            <a class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>◫</span> Resumen</a>
            <a class="nav-item {{ request()->routeIs('admin.hoteles.*') ? 'active' : '' }}" href="{{ route('admin.hoteles.index') }}"><span>⌂</span> Hoteles <em>{{ auth()->user()->isMasterAdmin() ? \App\Models\Hotel::count() : 1 }}</em></a>
            <a class="nav-item {{ request()->routeIs('admin.habitaciones.*') ? 'active' : '' }}" href="{{ route('admin.habitaciones.index') }}"><span>▦</span> Habitaciones</a>
            <a class="nav-item {{ request()->routeIs('admin.reservas.*') ? 'active' : '' }}" href="{{ route('admin.reservas.index') }}"><span>▤</span> Reservas</a>
            @if(auth()->user()->isAdmin())<a class="nav-item {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}"><span>♙</span> Equipo</a>@endif
        </nav>
        <div class="sidebar-bottom"><form action="{{ route('logout') }}" method="POST" class="logout-form">@csrf<button class="logout-button" type="submit">↪ &nbsp; Cerrar sesión</button></form><div class="support-card"><span class="support-spark">✳</span><b>Tu hotel, en armonía</b><p>Administra cada detalle desde un solo lugar.</p></div><div class="profile"><span class="profile-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->isMasterAdmin() ? 'Administrador maestro' : (auth()->user()->role === 'admin' ? 'Administrador de sucursal' : 'Personal de sucursal') }}</small></span><button aria-label="Opciones">···</button></div></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><button class="menu-button" id="menu-button" aria-label="Abrir menú">☰</button><div class="crumb"><a href="{{ route('home') }}">Nido Hotel</a><i>/</i><b>@yield('breadcrumb', 'Resumen')</b></div><div class="topbar-right"><span class="online"><i></i> Sistema activo</span><span class="top-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></div></header>
        <div class="page">@if(session('success'))<div class="flash-success"><span>✓</span>{{ session('success') }}</div>@endif @yield('content')<footer class="footer"><span>© {{ date('Y') }} Nido Hotel Management</span><span>Hospitalidad, con intención <i>✳</i></span></footer></div>
    </main>
</div>
<script>document.getElementById('menu-button')?.addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('open'));document.addEventListener('click',e=>{if(innerWidth<760&&!e.target.closest('#sidebar')&&!e.target.closest('#menu-button'))document.getElementById('sidebar').classList.remove('open')});</script>
<script>document.querySelectorAll('[data-image-preview]').forEach(input=>{const preview=document.getElementById(input.dataset.imagePreview);let previewUrl=null;input.addEventListener('change',()=>{if(previewUrl)URL.revokeObjectURL(previewUrl);const file=input.files[0];previewUrl=file?URL.createObjectURL(file):null;const original=preview.dataset.original||'';if(previewUrl)preview.src=previewUrl;else if(original)preview.src=original;else preview.removeAttribute('src');preview.hidden=!previewUrl&&!original})});</script>
</body></html>
