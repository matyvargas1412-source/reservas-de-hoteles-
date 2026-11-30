@extends('layouts.app')
@section('title', 'Habitaciones')
@section('breadcrumb', 'Habitaciones')
@section('content')
<div class="welcome compact">
    <div><div class="eyebrow"><span>✳</span> ESPACIOS PARA DESCANSAR</div><h1>Habitaciones.</h1><p>Consulta el inventario y la disponibilidad.</p></div>
    @if(auth()->user()->isAdmin())<a class="button button-primary" href="{{ route('admin.habitaciones.create') }}"><span>＋</span> Agregar habitación</a>@endif
</div>
<div class="room-filters">
    <a class="filter-chip {{ !request('estado') ? 'selected' : '' }}" href="{{ route('admin.habitaciones.index', request()->only('hotel_id')) }}">Todas <b>{{ $habitaciones->count() }}</b></a>
    @foreach(['Disponible','Ocupada','En limpieza'] as $estado)<a class="filter-chip {{ request('estado') === $estado ? 'selected' : '' }}" href="{{ route('admin.habitaciones.index', array_merge(request()->only('hotel_id'), ['estado' => $estado])) }}">{{ $estado }}</a>@endforeach
    @if(auth()->user()->isMasterAdmin())<select class="hotel-select" aria-label="Filtrar por hotel" onchange="location.href=this.value"><option value="{{ route('admin.habitaciones.index', request()->only('estado')) }}">Todos los hoteles</option>@foreach($hoteles as $hotel)<option value="{{ route('admin.habitaciones.index', array_merge(request()->only('estado'), ['hotel_id' => $hotel->id])) }}" @selected((string)request('hotel_id') === (string)$hotel->id)>{{ $hotel->nombre }}</option>@endforeach</select>@endif
</div>
<div class="room-grid">
    @forelse($habitaciones as $habitacion)
        <article class="room-card"><div class="room-photo"><img class="room-image" src="{{ $habitacion->image_path ? asset('storage/'.$habitacion->image_path) : ['https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1000&q=85', 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1000&q=85', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1000&q=85', 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1000&q=85', 'https://images.unsplash.com/photo-1615571022217-87c649c28545?auto=format&fit=crop&w=1000&q=85'][$loop->index % 5] }}" alt="Interior de {{ $habitacion->tipo }} · habitación {{ $habitacion->numero }}" loading="lazy"><span class="room-number">HAB. {{ $habitacion->numero }}</span><span class="state-badge state-{{ \Illuminate\Support\Str::slug($habitacion->estado) }}">{{ $habitacion->estado }}</span></div><div class="room-card-body"><span class="section-label">{{ $habitacion->hotel?->nombre ?? 'Hotel' }}</span><h2>{{ $habitacion->tipo }}</h2><div class="room-card-foot"><span><b>Bs {{ number_format($habitacion->precio, 2, ',', '.') }}</b><small>por noche</small></span><span class="room-arrow">→</span></div>@if(auth()->user()->isAdmin())<a class="inline-link" href="{{ route('admin.habitaciones.edit', $habitacion) }}">Editar habitación →</a>@endif</div></article>
    @empty
        <div class="surface empty-room"><span class="empty-icon">▦</span><b>No encontramos habitaciones</b><p>Las habitaciones registradas aparecerán aquí.</p>@if(auth()->user()->isAdmin())<a class="inline-link" href="{{ route('admin.habitaciones.create') }}">Agregar primera habitación →</a>@endif</div>
    @endforelse
</div>
@endsection
