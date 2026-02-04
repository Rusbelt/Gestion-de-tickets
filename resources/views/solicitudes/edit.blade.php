<!-- resources/views/solicitudes/edit.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="display-4">Editar Solicitud</h1>
    <form action="{{ route('solicitudes.update', $solicitud->id_solicitud) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="id_tienda">Tienda</label>
            <select name="id_tienda" id="id_tienda" class="form-control">
                @foreach($tiendas as $tienda)
                    <option value="{{ $tienda->id }}" {{ $solicitud->id_tienda == $tienda->id ? 'selected' : '' }}>{{ $tienda->marca }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="id_prioridad">Prioridad</label>
            <select name="id_prioridad" id="id_prioridad" class="form-control">
                @foreach($prioridades as $prioridad)
                    <option value="{{ $prioridad->id }}" {{ $solicitud->id_prioridad == $prioridad->id ? 'selected' : '' }}>{{ $prioridad->descripcion }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="id_tipo_traslado">Tipo de Traslado</label>
            <select name="id_tipo_traslado" id="id_tipo_traslado" class="form-control">
                @foreach($tipo_traslados as $tipo_traslado)
                    <option value="{{ $tipo_traslado->id }}" {{ $solicitud->id_tipo_traslado == $tipo_traslado->id ? 'selected' : '' }}>{{ $tipo_traslado->descripcion }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="id_tipolabores">Tipo de Labor</label>
            <select name="id_tipolabores" id="id_tipolabores" class="form-control">
                @foreach($tipolabores as $tipolabor)
                    <option value="{{ $tipolabor->id }}" {{ $solicitud->id_tipolabores == $tipolabor->id ? 'selected' : '' }}>{{ $tipolabor->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="numero_ticket">Número de Ticket</label>
            <input type="text" name="numero_ticket" id="numero_ticket" class="form-control" value="{{ $solicitud->numero_ticket }}">
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select name="estado" id="estado" class="form-control">
                <option value="SOLICITADO" {{ $solicitud->estado == 'SOLICITADO' ? 'selected' : '' }}>SOLICITADO</option>
                <option value="EN PROCESO" {{ $solicitud->estado == 'EN PROCESO' ? 'selected' : '' }}>EN PROCESO</option>
                <option value="FINALIZADO" {{ $solicitud->estado == 'FINALIZADO' ? 'selected' : '' }}>FINALIZADO</option>
                <option value="CERRADO" {{ $solicitud->estado == 'CERRADO' ? 'selected' : '' }}>CERRADO</option>
            </select>
        </div>

        <div class="form-group">
            <label for="imagen_solicitud_path">Imagen</label>
            @if($solicitud->imagen_solicitud_path)
                <div>
                    <img src="{{ asset('storage/' . $solicitud->imagen_solicitud_path) }}" alt="Imagen de la solicitud" width="100">
                </div>
            @endif
            <input type="file" name="imagen_solicitud_path" id="imagen_solicitud_path" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Solicitud</button>
        <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
