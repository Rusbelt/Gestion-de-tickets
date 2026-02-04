@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Configuración del Perfil</h1>
    <p>Nombre: {{ Auth::user()->name }}</p>
    <p>Correo Electrónico: {{ Auth::user()->email }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Cerrar Sesión</button>
    </form>
</div>
@endsection
