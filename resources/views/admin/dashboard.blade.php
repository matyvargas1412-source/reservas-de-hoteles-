@extends('layouts.app')
@section('title', 'Resumen')
@section('content')
<div class="welcome">
    <div><div class="eyebrow"><span>✳</span> {{ now()->locale('es')->translatedFormat('l, d \\d\\e F Y') }}</div><h1>Resumen del hotel.</h1><p>Consulta reservas y disponibilidad desde un solo lugar.</p></div>
    @if(auth()->user()->isMasterAdmin())<a class="button button-primary" href="{{ route('admin.hoteles.create') }}"><span>＋</span> Registrar hotel</a>@endif
</div>
<section class="metrics">
    <article class="metric"><div class="metric-head"><span>Hoteles registrados</span><i class="metric-icon green">⌂</i></div><strong>{{ $hotelesCount }}</strong><small>Propiedades en tu cartera</small><div class="metric-line green-line"></div></article>
    <article class="metric"><div class="metric-head"><span>Habitaciones</span><i class="metric-icon gold">▦</i></div><strong>{{ $habitacionesCount }}</strong><small>En todos tus hoteles</small><div class="metric-line gold-line"></div></article>
    <article class="metric"><div class="metric-head"><span>Disponibles ahora</span><i class="metric-icon blue">✳</i></div><strong>{{ $disponiblesCount }}</strong><small>Listas para recibir huéspedes</small><div class="metric-line blue-line"></div></article>
    <article class="metric"><div class="metric-head"><span>Reservas activas</span><i class="metric-icon blush">▤</i></div><strong>{{ $reservasCount }}</strong><small>Estancias por atender</small><div class="metric-line blush-line"></div></article>
</section>
<section class="dashboard-grid">
    <article class="surface hotels-card">
        <div class="section-head"><div><span class="section-label">TU CARTERA</span><h2>Hoteles</h2></div><a class="inline-link" href="{{ route('admin.hoteles.index') }}">Ver todos <span>→</span></a></div>
        @forelse($hoteles as $hotel)
            <a class="hotel-row" href="{{ route('admin.habitaciones.index', ['hotel_id' => $hotel->id]) }}"><span class="hotel-monogram">{{ mb_substr($hotel->nombre, 0, 1) }}</span><span class="hotel-info"><b>{{ $hotel->nombre }}</b><small>{{ $hotel->direccion }}</small></span><span class="hotel-room-count">{{ $hotel->habitaciones_count }} hab.</span><span class="row-arrow">→</span></a>
        @empty
            <div class="empty-state"><span class="empty-icon">⌂</span><b>Aún no hay hoteles</b><p>Las propiedades registradas aparecerán aquí.</p>@if(auth()->user()->isMasterAdmin())<a class="inline-link" href="{{ route('admin.hoteles.create') }}">Registrar primer hotel →</a>@endif</div>
        @endforelse
    </article>
    <article class="surface quick-card">
        <div class="section-head"><div><span class="section-label">ACCESOS RÁPIDOS</span><h2>Acciones</h2></div></div>
        @if(auth()->user()->isMasterAdmin())
            <a class="quick-link" href="{{ route('admin.hoteles.create') }}"><span class="quick-icon">＋</span><span><b>Añadir un hotel</b><small>Registra una propiedad</small></span><i>→</i></a>
        @endif
        @if(auth()->user()->isAdmin())
            <a class="quick-link" href="{{ route('admin.habitaciones.create') }}"><span class="quick-icon gold-icon">▦</span><span><b>Añadir habitación</b><small>Elige hotel, tipo y precio</small></span><i>→</i></a>
        @endif
        <a class="quick-link" href="{{ route('admin.habitaciones.index') }}"><span class="quick-icon blue-icon">⌕</span><span><b>Ver habitaciones</b><small>Consulta su disponibilidad</small></span><i>→</i></a>
        <a class="quick-link" href="{{ route('admin.reservas.index') }}"><span class="quick-icon">▤</span><span><b>Revisar reservas</b><small>Confirma las solicitudes</small></span><i>→</i></a>
    </article>
</section>
<section class="surface activity" id="actividad"><div class="section-head"><div><span class="section-label">OPERACIÓN</span><h2>Estado de habitaciones</h2></div><a class="inline-link" href="{{ route('admin.habitaciones.index') }}">Ver habitaciones <span>→</span></a></div><div class="status-strip"><span><i class="status-dot available-dot"></i>Disponibles <b>{{ $disponiblesCount }}</b></span><span><i class="status-dot occupied-dot"></i>Ocupadas <b>{{ $ocupadasCount }}</b></span><span><i class="status-dot cleaning-dot"></i>En limpieza <b>{{ $limpiezaCount }}</b></span><div class="status-track"><i style="width:{{ $habitacionesCount ? round($ocupadasCount / $habitacionesCount * 100) : 0 }}%"></i></div></div></section>
<section class="surface activity"><div class="section-head"><div><span class="section-label">ÚLTIMAS SOLICITUDES</span><h2>Reservas recientes</h2></div><a class="inline-link" href="{{ route('admin.reservas.index') }}">Ver todas <span>→</span></a></div>
    @forelse($reservas as $reserva)
        <div class="hotel-row"><span class="hotel-monogram">{{ mb_strtoupper(mb_substr($reserva->usuario->name, 0, 1)) }}</span><span class="hotel-info"><b>{{ $reserva->usuario->name }}</b><small>{{ $reserva->habitacion->hotel->nombre }} · {{ $reserva->habitacion->tipo }} · {{ $reserva->fecha_entrada->format('d/m') }} — {{ $reserva->fecha_salida->format('d/m') }}</small></span><span class="state-badge-table state-{{ \Illuminate\Support\Str::slug($reserva->estado) }}">{{ $reserva->estado }}</span></div>
    @empty
        <div class="empty-state"><b>Aún no hay solicitudes.</b><p>Las reservas aparecerán aquí.</p></div>
    @endforelse
</section>
@endsection
