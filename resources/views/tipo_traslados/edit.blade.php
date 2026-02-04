@extends('layouts.app')

@section('title', 'Editar Tipo de Traslado')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">Editar Tipo de Traslado</div>
        <div class="card-body">
            <form action="{{ route('tipo-traslados.update', $traslado->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="descripcion">Descripción</label>
                        <input type="text" name="descripcion" class="form-control" id="descripcion" value="{{ $traslado->descripcion }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('tipo-traslados.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
