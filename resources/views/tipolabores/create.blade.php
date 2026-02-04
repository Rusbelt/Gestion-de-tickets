@extends('layouts.app')

@section('title', 'Crear Tipo de Labor')

@section('content')


<div class="container mt-5">
    <form action="{{ route('tipolabores.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Crear tipo de labor</h4>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="descripcion">Descripción</label>
                        <input type="text" class="form-control" id="descripcion" name="descipcion" placeholder="Ingrese una descripción" required>
                    </div>
                </div>

            </div>
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('tipolabores.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </form>
</div>
@endsection