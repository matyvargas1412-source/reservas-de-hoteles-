@extends('layouts.app')
@section('title', 'Editar habitación')
@section('breadcrumb', 'Editar habitación')
@section('content')
<div class="welcome compact"><div><div class="eyebrow"><span>✳</span> ACTUALIZAR ESPACIO</div><h1>Editar habitación.</h1><p>Modifica los datos de la habitación {{ $habitacion->numero }}.</p></div></div>
<div class="surface form-surface">
    <div class="form-heading"><span class="form-icon room-form-icon">▦</span><div><span class="section-label">DETALLES DE HABITACIÓN</span><h2>Información del espacio</h2><p>Hotel: {{ $habitacion->hotel->nombre }}</p></div></div>
    @if($errors->any())<div class="form-errors"><b>Revisa estos datos:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form action="{{ route('admin.habitaciones.update', $habitacion) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="form-fields">
            <label class="field">Número de habitación<input name="numero" value="{{ old('numero', $habitacion->numero) }}" required maxlength="20"></label>
            <label class="field">Tipo de habitación<input name="tipo" value="{{ old('tipo', $habitacion->tipo) }}" required maxlength="100"></label>
            <label class="field">Precio por noche (Bs)<input name="precio" type="number" step="0.01" min="0" value="{{ old('precio', $habitacion->precio) }}" required></label>
            <label class="field">Estado<select name="estado" required>@foreach(['Disponible','Ocupada','En limpieza','Mantenimiento'] as $estado)<option value="{{ $estado }}" @selected(old('estado', $habitacion->estado) === $estado)>{{ $estado }}</option>@endforeach</select></label>
            <label class="field full">Foto de la habitación (opcional)<input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview="room-image-preview"><small>JPG, PNG o WebP; máximo 5 MB.</small></label>
            <div class="field full"><img id="room-image-preview" class="room-upload-preview" alt="Vista previa de la habitación" src="{{ $habitacion->image_path ? asset('storage/'.$habitacion->image_path) : '' }}" data-original="{{ $habitacion->image_path ? asset('storage/'.$habitacion->image_path) : '' }}" @if(!$habitacion->image_path) hidden @endif></div>
        </div>
        <div class="form-actions"><a class="button button-secondary" href="{{ route('admin.habitaciones.index') }}">Cancelar</a><button class="button button-primary" type="submit">Guardar cambios <span>→</span></button></div>
    </form>
</div>
@endsection
