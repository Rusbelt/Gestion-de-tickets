@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="display-4 mb-4">Crear Nueva Orden de Trabajo</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orden_trabajo.store') }}" method="POST" class="card shadow-sm p-4">
        @csrf

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="solicitud_id">Solicitud:</label>
                <select name="solicitud_id" id="solicitud_id" class="form-control">
                    <option value="">Seleccione una solicitud</option>
                    @foreach($solicitudes as $solicitud)
                        <option value="{{ $solicitud->id_solicitud }}" 
                                data-numero-ticket="{{ $solicitud->numero_ticket }}" 
                                data-imagen-solicitud-path="{{ $solicitud->imagen_solicitud_path }}">
                            {{ $solicitud->numero_ticket }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="tienda_id">Tienda:</label>
                <select name="tienda_id" id="tienda_id" class="form-control">
                    @foreach($tiendas as $tienda)
                        <option value="{{ $tienda->id }}">{{ $tienda->marca }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="prioridad_id">Prioridad:</label>
                <select name="prioridad_id" id="prioridad_id" class="form-control">
                    @foreach($prioridades as $prioridad)
                        <option value="{{ $prioridad->id }}">{{ $prioridad->descripcion }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="tipo_traslado_id">Tipo de Traslado:</label>
                <select name="tipo_traslado_id" id="tipo_traslado_id" class="form-control">
                    @foreach($tipoTraslados as $tipoTraslado)
                        <option value="{{ $tipoTraslado->id }}">{{ $tipoTraslado->descripcion }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="tecnico_id">Técnico:</label>
                <select name="tecnico_id" id="tecnico_id" class="form-control">
                    @foreach($tecnicos as $tecnico)
                        <option value="{{ $tecnico->id_tecnico }}">{{ $tecnico->nombres }} {{ $tecnico->apellido_paterno }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="numero_ticket">Número de Ticket:</label>
                <input type="text" name="numero_ticket" id="numero_ticket" class="form-control" value="{{ old('numero_ticket') }}" readonly>
            </div>
        </div>

        <div class="form-group">
            <label for="imagen_solicitud_path">Imagen:</label>
            <div>
                <img id="imagen_solicitud_preview" src="#" alt="Imagen de la solicitud" width="300" style="display: none;">
            </div>
            <input type="hidden" name="imagen_solicitud_path" id="imagen_solicitud_path">
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="tipolabor_id">Tipo de Labores:</label>
                <select name="tipolabor_id" id="tipolabor_id" class="form-control">
                    @foreach($tipolabores as $tipolabor)
                        <option value="{{ $tipolabor->id }}">{{ $tipolabor->descripcion }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="estado">Estado:</label>
                <select name="estado" id="estado" class="form-control">
                    <option value="SOLICITADO" selected>SOLICITADO</option>
                    <option value="EN PROCESO">EN PROCESO</option>
                    <option value="FINALIZADO">FINALIZADO</option>
                    <option value="CERRADO">CERRADO</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary mr-2">Crear Orden de Trabajo</button>
                <a href="{{ route('orden_trabajo.index') }}" class="btn btn-secondary">Volver a la lista de órdenes</a>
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
