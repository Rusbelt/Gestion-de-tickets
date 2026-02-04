<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\PrioridadController;
use App\Http\Controllers\TipoTrasladoController;
use App\Http\Controllers\TipolaboreController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\OrdenTrabajoController;
use App\Http\Controllers\DashboardController;

// Rutas accesibles para todos los usuarios autenticados
Route::middleware(['auth'])->group(function () {
    Route::resource('solicitudes', SolicitudController::class);
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');
});
Route::post('/solicitudes/{id}/update-status', [SolicitudController::class, 'updateStatus'])->name('solicitudes.updateStatus');

// Rutas específicas para el rol de administrador
Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::resource('tecnicos', TecnicoController::class);
    Route::resource('tipo-traslados', TipoTrasladoController::class);
    Route::resource('prioridades', PrioridadController::class);
    Route::resource('tiendas', TiendaController::class);
    Route::resource('tipolabores', TipolaboreController::class);
});

// Rutas de autenticación
Route::get('/', [AuthController::class, 'showLoginForm']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::resource('orden_trabajo', OrdenTrabajoController::class)->middleware('auth');

