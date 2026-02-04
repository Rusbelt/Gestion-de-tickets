<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use Illuminate\Http\Request;

class AdminSolicitudController extends Controller
{
    public function index()
    {
        $solicitudes = Solicitud::with('tienda', 'prioridad', 'tipoTraslado', 'tipoLabores')->get();
        return view('admin.solicitudes.index', compact('solicitudes'));
    }

    public function show($id)
    {
        $solicitud = Solicitud::with('tienda', 'prioridad', 'tipoTraslado', 'tipoLabores')->find($id);

        if (!$solicitud) {
            return redirect()->route('admin.solicitudes.index')->with('error', 'Solicitud no encontrada.');
        }

        return view('admin.solicitudes.show', compact('solicitud'));
    }

    public function destroy($id)
    {
        $solicitud = Solicitud::find($id);

        if ($solicitud) {
            $solicitud->delete();
            return redirect()->route('admin.solicitudes.index')->with('success', 'Solicitud eliminada con éxito.');
        }

        return redirect()->route('admin.solicitudes.index')->with('error', 'Solicitud no encontrada.');
    }
}
