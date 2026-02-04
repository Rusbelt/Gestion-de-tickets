<!-- resources/views/solicitudes/create.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="display-4 mb-4">Crear Nueva Solicitud</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('solicitudes.store') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
        @csrf

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="id_tienda">Tienda:</label>
                <select name="id_tienda" id="id_tienda" class="form-control">
                    @foreach($tiendas as $tienda)
                        <option value="{{ $tienda->id }}">{{ $tienda->marca }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="id_prioridad">Prioridad:</label>
                <select name="id_prioridad" id="id_prioridad" class="form-control">
                    @foreach($prioridades as $prioridad)
                        <option value="{{ $prioridad->id }}">{{ $prioridad->descripcion }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="id_tipo_traslado">Tipo de Traslado:</label>
                <select name="id_tipo_traslado" id="id_tipo_traslado" class="form-control">
                    @foreach($tipo_traslados as $tipo_traslado)
                        <option value="{{ $tipo_traslado->id }}">{{ $tipo_traslado->descripcion }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="numero_ticket">Número de Ticket:</label>
                <input type="text" name="numero_ticket" id="numero_ticket" class="form-control" value="{{ old('numero_ticket') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="imagen_solicitud_path">Imagen:</label>
            <input type="file" name="imagen_solicitud_path" id="imagen_solicitud_path" class="form-control-file">
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="id_tipolabores">Tipo de Labores:</label>
                <select name="id_tipolabores" id="id_tipolabores" class="form-control">
                    @foreach($tipolabores as $tipolabor)
                        <option value="{{ $tipolabor->id }}">{{ $tipolabor->descripcion }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="estado">Estado:</label>
                @if(Auth::user()->role === 'administrador')

                <select name="estado" id="estado" class="form-control">
                    <option value="SOLICITADO" selected>SOLICITADO</option>
                    <option value="EN PROCESO">EN PROCESO</option>
                    <option value="FINALIZADO">FINALIZADO</option>
                    <option value="CERRADO">CERRADO</option>
                </select>
                @else
                    <input type="text" name="estado" id="estado" class="form-control" value="SOLICITADO" readonly>
                @endif
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary mr-2">Crear Solicitud</button>
                <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Volver a la lista de solicitudes</a>
            </div>
        </div>
    </form>
</div>
@endsection
