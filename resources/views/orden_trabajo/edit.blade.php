@extends('layouts.app')

@section('content')
<div class="container mt-5">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orden_trabajo.update', $ordenTrabajo->id_orden_trabajo) }}" method="POST" class="card shadow-sm p-4">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="solicitud_id">Solicitud:</label>
                <select name="solicitud_id" id="solicitud_id" class="form-control">
                    @foreach($solicitudes as $solicitud)
                        <option value="{{ $solicitud->id_solicitud }}" 
                                data-numero-ticket="{{ $solicitud->numero_ticket }}" 
                                data-imagen-solicitud-path="{{ $solicitud->imagen_solicitud_path }}"
                                {{ $solicitud->id_solicitud == $ordenTrabajo->solicitud_id ? 'selected' : '' }}>
                            {{ $solicitud->numero_ticket }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="tienda_id">Tienda:</label>
                <select name="tienda_id" id="tienda_id" class="form-control">
                    @foreach($tiendas as $tienda)
                        <option value="{{ $tienda->id }}" {{ $tienda->id == $ordenTrabajo->tienda_id ? 'selected' : '' }}>{{ $tienda->marca }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="prioridad_id">Prioridad:</label>
                <select name="prioridad_id" id="prioridad_id" class="form-control">
                    @foreach($prioridades as $prioridad)
                        <option value="{{ $prioridad->id }}" {{ $prioridad->id == $ordenTrabajo->prioridad_id ? 'selected' : '' }}>{{ $prioridad->descripcion }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="tipo_traslado_id">Tipo de Traslado:</label>
                <select name="tipo_traslado_id" id="tipo_traslado_id" class="form-control">
                    @foreach($tipoTraslados as $tipoTraslado)
                        <option value="{{ $tipoTraslado->id }}" {{ $tipoTraslado->id == $ordenTrabajo->tipo_traslado_id ? 'selected' : '' }}>{{ $tipoTraslado->descripcion }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="tecnico_id">Técnico:</label>
                <select name="tecnico_id" id="tecnico_id" class="form-control">
                    @foreach($tecnicos as $tecnico)
                        <option value="{{ $tecnico->id_tecnico }}" {{ $tecnico->id_tecnico == $ordenTrabajo->tecnico_id ? 'selected' : '' }}>
                            {{ $tecnico->nombres }} {{ $tecnico->apellido_paterno }} {{ $tecnico->apellido_materno }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="numero_ticket">Número de Ticket:</label>
                <input type="text" name="numero_ticket" id="numero_ticket" class="form-control" value="{{ $ordenTrabajo->numero_ticket }}" readonly>
            </div>
        </div>

        <div class="form-group">
            <label for="imagen_solicitud_path">Imagen:</label>
            <div>
                @if($ordenTrabajo->imagen_solicitud_path)
                    <img id="imagen_solicitud_preview" src="{{ asset('storage/' . $ordenTrabajo->imagen_solicitud_path) }}" alt="Imagen de la solicitud" width="300">
                @else
                    <img id="imagen_solicitud_preview" src="#" alt="Imagen de la solicitud" width="300" style="display: none;">
                @endif
            </div>
            <input type="hidden" name="imagen_solicitud_path" id="imagen_solicitud_path" value="{{ $ordenTrabajo->imagen_solicitud_path }}">
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="tipolabor_id">Tipo de Labores:</label>
                <select name="tipolabor_id" id="tipolabor_id" class="form-control">
                    @foreach($tipolabores as $tipolabor)
                        <option value="{{ $tipolabor->id }}" {{ $tipolabor->id == $ordenTrabajo->tipolabor_id ? 'selected' : '' }}>{{ $tipolabor->descripcion }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="estado">Estado:</label>
                <select name="estado" id="estado" class="form-control">
                    <option value="SOLICITADO" {{ $ordenTrabajo->estado == 'SOLICITADO' ? 'selected' : '' }}>SOLICITADO</option>
                    <option value="EN PROCESO" {{ $ordenTrabajo->estado == 'EN PROCESO' ? 'selected' : '' }}>EN PROCESO</option>
                    <option value="FINALIZADO" {{ $ordenTrabajo->estado == 'FINALIZADO' ? 'selected' : '' }}>FINALIZADO</option>
                    <option value="CERRADO" {{ $ordenTrabajo->estado == 'CERRADO' ? 'selected' : '' }}>CERRADO</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-12 text-center">
                <button type="submit" class="btn btn-primary mr-2">Actualizar Orden de Trabajo</button>
                <a href="{{ route('orden_trabajo.index') }}" class="btn btn-secondary">Volver a la lista de órdenes de trabajo</a>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var solicitudSelect = document.getElementById('solicitud_id');
        var numeroTicketInput = document.getElementById('numero_ticket');
        var imagenSolicitudInput = document.getElementById('imagen_solicitud_path');
        var imagenSolicitudPreview = document.getElementById('imagen_solicitud_preview');

        solicitudSelect.addEventListener('change', function () {
            var selectedOption = solicitudSelect.options[solicitudSelect.selectedIndex];
            var numeroTicket = selectedOption.getAttribute('data-numero-ticket');
            var imagenSolicitudPath = selectedOption.getAttribute('data-imagen-solicitud-path');

            numeroTicketInput.value = numeroTicket ? numeroTicket : '';
            imagenSolicitudInput.value = imagenSolicitudPath ? imagenSolicitudPath : '';

            if (imagenSolicitudPath) {
                imagenSolicitudPreview.src = '/storage/' + imagenSolicitudPath;
                imagenSolicitudPreview.style.display = 'block';
            } else {
                imagenSolicitudPreview.style.display = 'none';
            }
        });
    });
</script>
@endsection
