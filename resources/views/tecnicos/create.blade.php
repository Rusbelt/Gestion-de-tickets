@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <form action="{{ route('tecnicos.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Crear nuevo Técnico</h4>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="tipo_documento">Tipo Documento</label>
                        <select class="form-control" id="tipo_documento" name="tipo_documento" required>
                            <option value="DNI">DNI</option>
                            <option value="CE">CE</option>
                            <option value="PASS">PASS</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="numero_documento">Número Documento</label>
                        <input type="text" class="form-control" id="numero_documento" name="numero_documento" placeholder="Ingrese el número de documento" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nombres">Nombres</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Ingrese los nombres" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="telefono">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Ingrese el teléfono" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="apellido_paterno">Apellido Paterno</label>
                        <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" placeholder="Ingrese el apellido paterno" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="provincia">Provincia</label>
                        <input type="text" class="form-control" id="provincia" name="provincia" placeholder="Ingrese la provincia" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="apellido_materno">Apellido Materno</label>
                        <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" placeholder="Ingrese el apellido materno" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="telefono_familiar">Teléfono Familiar</label>
                        <input type="text" class="form-control" id="telefono_familiar" name="telefono_familiar" placeholder="Ingrese el teléfono familiar" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Ingrese el email" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="direccion">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Ingrese la dirección" required>
                    </div>
                </div>
            </div>
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </form>
</div>
@endsection
