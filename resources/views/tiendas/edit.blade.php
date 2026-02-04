@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <form action="{{ route('tiendas.update', $tienda->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Editar Tienda</h4>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="marca">Marca</label>
                        <input type="text" class="form-control" id="marca" name="marca" value="{{ $tienda->marca }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="codigo">Código</label>
                        <input type="text" class="form-control" id="codigo" name="codigo" value="{{ $tienda->codigo }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="descripcion">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="2" required>{{ $tienda->descripcion }}</textarea>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="direccion">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" value="{{ $tienda->direccion }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="provincia">Provincia</label>
                        <input type="text" class="form-control" id="provincia" name="provincia" value="{{ $tienda->provincia }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="distrito">Distrito</label>
                        <input type="text" class="form-control" id="distrito" name="distrito" value="{{ $tienda->distrito }}" required>
                    </div>
                </div>
            </div>
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('tiendas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </form>
</div>
@endsection
