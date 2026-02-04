@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card" style="width: 20rem;">
        <div class="card-header text-center">
            <img src="/path/to/your/logo.png" alt="Logo" class="img-fluid mb-2" style="max-height: 50px;">
            <h4>DEVESOFT</h4>
            <p class="mb-0">Crear una nueva cuenta</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirmar Contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block mt-3">Registrar</button>
            </form>
            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Ya tengo cuenta</a>
            </div>
        </div>
    </div>
</div>
@endsection
