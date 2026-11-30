@extends('layouts.app')
@section('title', 'Registrar hotel')
@section('breadcrumb', 'Nuevo hotel')
@section('content')
<div class="welcome compact"><div><div class="eyebrow"><span>✳</span> NUEVA PROPIEDAD</div><h1>Un nuevo destino.</h1><p>Cuéntanos lo esencial para preparar tu espacio de gestión.</p></div></div>
<div class="surface form-surface"><div class="form-heading"><span class="form-icon">⌂</span><div><span class="section-label">DETALLES DEL HOTEL</span><h2>Información de la propiedad</h2><p>Completa los datos principales de este hotel.</p></div></div>@if($errors->any())<div class="form-errors"><b>Revisa estos datos:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('admin.hoteles.store') }}" method="POST">@csrf<div class="form-fields"><label class="field full">Nombre del hotel<input name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Casa Oliva Boutique Hotel" required maxlength="255"><small>El nombre con el que identificarás esta propiedad.</small></label><label class="field full">Dirección<input name="direccion" value="{{ old('direccion') }}" placeholder="Calle, número, ciudad" required maxlength="255"></label><label class="field full">Teléfono <span class="optional">OPCIONAL</span><input name="telefono" value="{{ old('telefono') }}" placeholder="+591 700 00000" maxlength="20"></label></div><div class="form-actions"><a class="button button-secondary" href="{{ route('admin.hoteles.index') }}">Cancelar</a><button class="button button-primary" type="submit">Guardar hotel <span>→</span></button></div></form></div>
@endsection


