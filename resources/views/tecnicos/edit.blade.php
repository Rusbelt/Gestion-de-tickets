@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <form action="{{ route('tecnicos.update', $tecnico->id_tecnico) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Editar Técnico</h4>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="tipo_documento">Tipo Documento</label>
                        <select class="form-control" id="tipo_documento" name="tipo_documento" required>
                            <option value="DNI" {{ $tecnico->tipo_documento == 'DNI' ? 'selected' : '' }}>DNI</option>
                            <option value="CE" {{ $tecnico->tipo_documento == 'CE' ? 'selected' : '' }}>CE</option>
                            <option value="PASS" {{ $tecnico->tipo_documento == 'PASS' ? 'selected' : '' }}>PASS</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="numero_documento">Número Documento</label>
                        <input type="text" class="form-control" id="numero_documento" name="numero_documento" value="{{ $tecnico->numero_documento }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nombres">Nombres</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" value="{{ $tecnico->nombres }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="telefono">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="{{ $tecnico->telefono }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="apellido_paterno">Apellido Paterno</label>
                        <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="{{ $tecnico->apellido_paterno }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="apellido_materno">Apellido Materno</label>
                        <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="{{ $tecnico->apellido_materno }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="provincia">Provincia</label>
                        <input type="text" class="form-control" id="provincia" name="provincia" value="{{ $tecnico->provincia }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="telefono_familiar">Teléfono Familiar</label>
                        <input type="text" class="form-control" id="telefono_familiar" name="telefono_familiar" value="{{ $tecnico->telefono_familiar }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $tecnico->email }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="direccion">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" value="{{ $tecnico->direccion }}" required>
                    </div>
                </div>
            </div>
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </form>
</div>
@endsection
