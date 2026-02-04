<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitud;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Agrupar las solicitudes por estado y contarlas
        $solicitudesPorEstado = Solicitud::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado');

        dd($solicitudesPorEstado); // Verifica los datos aquí

        return view('dashboard.index', compact('solicitudesPorEstado'));
    }
}
