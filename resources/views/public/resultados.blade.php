@extends('layouts.public')
@section('title', 'Resultados de búsqueda')
@section('content')
<section class="results-wrap">
    <div class="public-eyebrow">ENCUENTRA TU PRÓXIMA ESTANCIA</div>
    <h1>@if(!empty($filters['destino'])){{ $filters['destino'] }}@else Explora nuestros hoteles @endif</h1>
    <p class="results-lead">{{ $hoteles->count() }} {{ $hoteles->count() === 1 ? 'hotel encontrado' : 'hoteles encontrados' }}</p>
    <form class="booking-search results-search" action="{{ route('buscar') }}" method="GET">
        <label class="search-field destination-field"><span class="search-icon" aria-hidden="true">⌕</span><span><small>DESTINO O HOTEL</small><input name="destino" placeholder="Ciudad o nombre del hotel" value="{{ $filters['destino'] ?? '' }}"></span></label>
        <label class="search-field"><span class="search-icon" aria-hidden="true">▣</span><span><small>LLEGADA</small><input name="entrada" type="date" min="{{ now()->toDateString() }}" value="{{ $filters['entrada'] ?? '' }}"></span></label>
        <label class="search-field"><span class="search-icon" aria-hidden="true">▣</span><span><small>SALIDA</small><input name="salida" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ $filters['salida'] ?? '' }}"></span></label>
        <button class="search-submit" type="submit">Buscar hoteles <span aria-hidden="true">→</span></button>
    </form>
    <div class="results-grid">
        @forelse($hoteles as $hotel)
            <article class="result-card"><div class="result-photo photo-{{ $loop->index % 5 }}"></div><div class="result-info"><span class="section-label">ESTANCIA DISPONIBLE</span><h2>{{ $hotel->nombre }}</h2><p>⌖ &nbsp;{{ $hotel->direccion }}</p><div class="result-amenities"><span>✳ Atención personalizada</span><span>⌂ Reserva directa</span></div><div class="result-bottom"><span><b>{{ $hotel->habitaciones->count() }}</b> habitaciones disponibles</span><a class="button button-dark" href="{{ route('public.hoteles.show', array_merge([$hotel], array_filter(['entrada'=>$filters['entrada']??null,'salida'=>$filters['salida']??null]))) }}">Ver habitaciones <span>→</span></a></div></div></article>
        @empty
            <div class="no-results"><span class="empty-icon" aria-hidden="true">⌕</span><h2>No encontramos disponibilidad por ahora.</h2><p>Prueba otras fechas o busca otro destino.</p><a href="{{ route('public.hoteles.index') }}" class="inline-link">Explorar todos los hoteles →</a></div>
        @endforelse
    </div>
</section>
@endsection
