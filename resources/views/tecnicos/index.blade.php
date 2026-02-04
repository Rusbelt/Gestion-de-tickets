@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Técnicos</h1>

    <form action="{{ route('tecnicos.index') }}" method="GET" class="mb-4">
        <div class="form-row">
            <div class="form-group col-md-3">
                <input type="text" name="numero_documento" class="form-control" placeholder="Número de Documento" value="{{ request('numero_documento') }}">
            </div>
            <div class="form-group col-md-3">
                <select name="tipo_documento" class="form-control">
                    <option value="">Tipo de Documento</option>
                    <option value="DNI" {{ request('tipo_documento') == 'DNI' ? 'selected' : '' }}>DNI</option>
                    <option value="CE" {{ request('tipo_documento') == 'CE' ? 'selected' : '' }}>CE</option>
                    <option value="PASS" {{ request('tipo_documento') == 'PASS' ? 'selected' : '' }}>PASS</option>
                </select>
            </div>
            <div class="form-group col-md-3">
                <input type="date" name="fecha_creacion" class="form-control" value="{{ request('fecha_creacion') }}">
            </div>
            <div class="form-group col-md-3">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </div>
    </form>

    <a href="{{ route('tecnicos.create') }}" class="btn btn-primary mb-3">Crear Nuevo Técnico</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo Documento</th>
                <th>Número Documento</th>
                <th>Nombres</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Provincia</th>
                <th>Teléfono</th>
                <th>Teléfono Familiar</th>
                <th>Email</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tecnicos as $tecnico)
            <tr>
                <td>{{ $tecnico->id_tecnico }}</td>
                <td>{{ $tecnico->tipo_documento }}</td>
                <td>{{ $tecnico->numero_documento }}</td>
                <td>{{ $tecnico->nombres }}</td>
                <td>{{ $tecnico->apellido_paterno }}</td>
                <td>{{ $tecnico->apellido_materno }}</td>
                <td>{{ $tecnico->provincia }}</td>
                <td>{{ $tecnico->telefono }}</td>
                <td>{{ $tecnico->telefono_familiar }}</td>
                <td>{{ $tecnico->email }}</td>
                <td>{{ $tecnico->direccion }}</td>
                <td>
                    <a href="{{ route('tecnicos.show', $tecnico->id_tecnico) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('tecnicos.edit', $tecnico->id_tecnico) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('tecnicos.destroy', $tecnico->id_tecnico) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
