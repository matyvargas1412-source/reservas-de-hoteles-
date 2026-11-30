@extends('layouts.app')
@section('title', 'Reservas')
@section('breadcrumb', 'Reservas')
@section('content')
<div class="welcome compact">
    <div><div class="eyebrow"><span>✳</span> SOLICITUDES DE ESTANCIA</div><h1>Reservas</h1><p>Revisa cada solicitud y confirma su estado.</p></div>
</div>
<div class="surface list-surface">
    <div class="section-head"><div><span class="section-label">ACTIVIDAD DE RESERVAS</span><h2>{{ $reservas->count() }} solicitudes</h2></div></div>
    @if($reservas->isEmpty())
        <div class="empty-state"><span class="empty-icon">▤</span><b>Aún no recibiste solicitudes</b><p>Cuando alguien envíe una solicitud aparecerá aquí.</p></div>
    @else
        <div class="table-scroll"><table class="data-table">
            <thead><tr><th>HUÉSPED</th><th>HOTEL / HABITACIÓN</th><th>ENTRADA</th><th>SALIDA</th><th>ESTADO</th><th>ACTUALIZAR</th></tr></thead>
            <tbody>@foreach($reservas as $reserva)
                <tr>
                    <td><div class="reservation-guest"><b>{{ $reserva->usuario->name }}</b><small>{{ $reserva->usuario->email }}</small></div></td>
                    <td>{{ $reserva->habitacion->hotel->nombre }}<small class="cell-sub">{{ $reserva->habitacion->tipo }} · {{ $reserva->habitacion->numero }}</small></td>
                    <td>{{ $reserva->fecha_entrada->format('d/m/Y') }}</td><td>{{ $reserva->fecha_salida->format('d/m/Y') }}</td>
                    <td><span class="state-badge-table state-{{ \Illuminate\Support\Str::slug($reserva->estado) }}">{{ $reserva->estado }}</span></td>
                    <td><form action="{{ route('admin.reservas.estado', $reserva) }}" method="POST" class="status-form">@csrf @method('PATCH')<select name="estado" aria-label="Estado de reserva"><option @selected($reserva->estado==='Pendiente')>Pendiente</option><option @selected($reserva->estado==='Confirmada')>Confirmada</option><option @selected($reserva->estado==='Cancelada')>Cancelada</option><option @selected($reserva->estado==='Finalizada')>Finalizada</option></select><button type="submit" title="Guardar estado" aria-label="Guardar estado">✓</button></form></td>
                </tr>
            @endforeach</tbody>
        </table></div>
    @endif
</div>
@endsection
