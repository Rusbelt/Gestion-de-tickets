<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVESOFT Dashboard</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    
    <style>
        body, html {
            height: 100%;
        }
        .navbar-custom {
            background-color: #2c3e50;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-text,
        .navbar-custom .nav-link {
            color: #ecf0f1;
        }
        .sidebar-wrapper {
            height: calc(100% - 70px); /* Ajustar según la altura de la barra de navegación */
            width: 250px;
            background-color: #2c3e50;
            color: #ecf0f1;
            position: fixed;
            top: 70px; /* Añadir espacio debajo de la barra de navegación */
            left: 0; /* Rellenar espacio a la izquierda */
            border-radius: 0 15px 15px 0;
            padding: 10px;
        }
        .sidebar-wrapper .list-group-item {
            background-color: #2c3e50;
            color: #ecf0f1;
            border: none;
            border-radius: 10px;
            margin-bottom: 5px;
        }
        .sidebar-wrapper .list-group-item:hover {
            background-color: #34495e;
        }
        .page-content-wrapper {
            margin-left: 260px; /* Ajustamos el margen para que coincida con la nueva posición del sidebar */
            padding: 20px;
            width: calc(100% - 260px); /* Ajustamos el ancho para que coincida con la nueva posición del sidebar */
        }
        .icon-circle {
            display: inline-block;
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            border-radius: 50%;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    @if(Auth::check())
        <nav class="navbar navbar-expand-lg navbar-custom">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('settings') }}">Perfil</a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    @endif
    <div class="d-flex">
        @if(Auth::check())
        <!-- Sidebar -->
        <div class="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4">
                <img src="/path/to/your/logo.png" alt="Logo" class="img-fluid mb-2" style="max-height: 50px;">
                <h4>MENU</h4>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action"><i class="fas fa-home mr-2"></i>Inicio</a>
                <a href="{{ route('solicitudes.index') }}" class="list-group-item list-group-item-action"><i class="fas fa-envelope mr-2"></i>Solicitudes</a>
                <a href="{{ route('settings') }}" class="list-group-item list-group-item-action"><i class="fas fa-cog mr-2"></i>Settings</a>
                @if(Auth::user()->role == 'administrador')
                    <a href="{{ route('tiendas.index') }}" class="list-group-item list-group-item-action"><i class="fas fa-store mr-2"></i>Tiendas</a>
                    <a href="{{route('prioridades.index')}}" class="list-group-item list-group-item-action"><i class="fas fa-exclamation-circle mr-2"></i>Prioridad</a>
                    <a href="{{route('tipo-traslados.index')}}" class="list-group-item list-group-item-action"><i class="fas fa-shipping-fast mr-2"></i>Tipo de Traslado</a>
                    <a href="{{route('tipolabores.index')}}" class="list-group-item list-group-item-action"><i class="fas fa-tasks mr-2"></i>Tipo de Labor</a>
                    <a href="{{route('tecnicos.index')}}" class="list-group-item list-group-item-action"><i class="fas fa-users mr-2"></i>Técnicos</a>
                    <a href="{{route('orden_trabajo.index')}}"class="list-group-item list-group-item-action"><i class="fas fa-clipboard-list mr-2"></i>Órdenes de Trabajo</a>
                @endif
            </div>
        </div>
        @endif
        <!-- Content -->
        <div class="page-content-wrapper">
            @yield('content')
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>


</html>
