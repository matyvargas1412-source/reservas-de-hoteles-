@extends('layouts.public')
@section('title', 'Encuentra tu lugar')
@section('content')
<section class="public-hero">
    <div class="public-hero-image"></div>
    <div class="public-hero-shade"></div>
    <div class="public-hero-copy">
        <span class="public-eyebrow">HOTELES EN LA PAZ, BOLIVIA</span>
        <h1>Tu próxima estancia<br>empieza aquí.</h1>
        <p>Encuentra un lugar cómodo y reserva directamente con nosotros.</p>
    </div>
</section>

<section class="search-section" id="buscar" aria-label="Buscar hoteles">
    <form class="booking-search" action="{{ route('buscar') }}" method="GET">
        <label class="search-field destination-field"><span class="search-icon" aria-hidden="true">⌕</span><span><small>DESTINO O HOTEL</small><input name="destino" placeholder="¿A dónde quieres ir?" value="{{ request('destino') }}"></span></label>
        <label class="search-field"><span class="search-icon" aria-hidden="true">▣</span><span><small>LLEGADA</small><input name="entrada" type="date" min="{{ now()->toDateString() }}" value="{{ request('entrada') }}"></span></label>
        <label class="search-field"><span class="search-icon" aria-hidden="true">▣</span><span><small>SALIDA</small><input name="salida" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ request('salida') }}"></span></label>
        <button class="search-submit" type="submit">Buscar hoteles <span aria-hidden="true">→</span></button>
    </form>
</section>

<section class="featured-section" id="hoteles">
    <div class="public-section-heading"><div><span class="section-label">ALOJAMIENTOS DISPONIBLES</span><h2>Elige dónde quedarte.</h2></div><a class="inline-link" href="{{ route('public.hoteles.index') }}">Ver todos los hoteles <span>→</span></a></div>
    <div class="featured-grid">
        @forelse($hoteles as $hotel)
            <a class="featured-card" href="{{ route('public.hoteles.show', $hotel) }}"><div class="featured-photo photo-{{ $loop->index % 5 }}"></div><span class="featured-tag">NIDO · {{ str_pad((string)$hotel->id, 2, '0', STR_PAD_LEFT) }}</span><div class="featured-copy"><span>{{ $hotel->direccion }}</span><h3>{{ $hotel->nombre }}</h3><small>{{ $hotel->habitaciones_count }} habitaciones disponibles <b aria-hidden="true">→</b></small></div></a>
        @empty
            <div class="no-featured"><span class="empty-icon" aria-hidden="true">⌂</span><b>Pronto encontrarás nuestras primeras estancias.</b><p>Estamos preparando nuestros espacios.</p></div>
        @endforelse
    </div>
</section>
@endsection
