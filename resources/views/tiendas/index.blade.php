@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Tiendas</h1>

    <!-- Formulario de Búsqueda -->
    <form action="{{ route('tiendas.index') }}" method="GET" class="mb-4">
        <div class="form-row">
            <div class="form-group col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, código o descripción" value="{{ request('search') }}">
            </div>
            <div class="form-group col-md-3">
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="form-group col-md-3">
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="btn btn-primary btn-block">Buscar</button>
            </div>
        </div>
    </form>

    <a href="{{ route('tiendas.create') }}" class="btn btn-primary mb-3">Crear Nueva Tienda</a>

    <!-- Tabla de Resultados -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Código</th>
                <th>Descripción</th>
                <th>Dirección</th>
                <th>Provincia</th>
                <th>Distrito</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tiendas as $tienda)
            <tr>
                <td>{{ $tienda->id }}</td>
                <td>{{ $tienda->marca }}</td>
                <td>{{ $tienda->codigo }}</td>
                <td>{{ $tienda->descripcion }}</td>
                <td>{{ $tienda->direccion }}</td>
                <td>{{ $tienda->provincia }}</td>
                <td>{{ $tienda->distrito }}</td>
                <td>
                    <a href="{{ route('tiendas.show', $tienda->id) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('tiendas.edit', $tienda->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('tiendas.destroy', $tienda->id) }}" method="POST" class="d-inline">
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
