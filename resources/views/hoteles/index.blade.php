@extends('layouts.app')
@section('title', 'Hoteles')
@section('breadcrumb', 'Hoteles')
@section('content')
<div class="welcome compact">
    <div><div class="eyebrow"><span>✳</span> ADMINISTRACIÓN DE PROPIEDADES</div><h1>Tus hoteles.</h1><p>Consulta las propiedades y sus habitaciones.</p></div>
    @if(auth()->user()->isMasterAdmin())<a class="button button-primary" href="{{ route('admin.hoteles.create') }}"><span>＋</span> Agregar hotel</a>@endif
</div>
<div class="surface list-surface">
    <div class="section-head"><div><span class="section-label">CARTERA HOTELERA</span><h2>{{ $hoteles->count() }} {{ $hoteles->count() === 1 ? 'hotel' : 'hoteles' }}</h2></div></div>
    @if($hoteles->isEmpty())
        <div class="empty-state"><span class="empty-icon">⌂</span><b>Aún no hay hoteles registrados</b><p>Las propiedades aparecerán aquí cuando se agreguen.</p>@if(auth()->user()->isMasterAdmin())<a class="button button-primary" href="{{ route('admin.hoteles.create') }}">Agregar primer hotel <span>→</span></a>@endif</div>
    @else
        <div class="table-scroll"><table class="data-table"><thead><tr><th>HOTEL</th><th>DIRECCIÓN</th><th>TELÉFONO</th><th>HABITACIONES</th><th></th></tr></thead><tbody>
            @foreach($hoteles as $hotel)
                <tr><td><div class="table-hotel"><span class="hotel-monogram">{{ mb_substr($hotel->nombre, 0, 1) }}</span><b>{{ $hotel->nombre }}</b></div></td><td>{{ $hotel->direccion }}</td><td>{{ $hotel->telefono ?: 'No registrado' }}</td><td><span class="count-chip">{{ $hotel->habitaciones_count }}</span></td><td><a class="table-action" href="{{ route('admin.habitaciones.index', ['hotel_id' => $hotel->id]) }}">Habitaciones <span>→</span></a></td></tr>
            @endforeach
        </tbody></table></div>
    @endif
</div>
@endsection
