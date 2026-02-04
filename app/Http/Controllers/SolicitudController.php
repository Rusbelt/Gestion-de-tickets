<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Models\Solicitud;
use App\Models\Tienda;
use App\Models\Prioridad;
use App\Models\TipoTraslado;
use App\Models\Tipolabore;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        $query = Solicitud::query();

        if ($request->filled('numero_ticket')) {
            $query->where('numero_ticket', 'like', '%' . $request->numero_ticket . '%');
        }

        if ($request->filled('fecha_creacion')) {
            $query->whereDate('created_at', $request->fecha_creacion);
        }

        $solicitudes = $query->with('tienda', 'prioridad', 'tipoTraslado', 'tipoLabores')->get();

        return view('solicitudes.index', compact('solicitudes'));
    }


    public function create()
    {
        $tiendas = Tienda::all();
        $prioridades = Prioridad::all();
        $tipo_traslados = TipoTraslado::all();
        $tipolabores = Tipolabore::all();
        return view('solicitudes.create', compact('tiendas', 'prioridades', 'tipo_traslados', 'tipolabores'));
    }

    public function show($id)
    {
        $solicitud = Solicitud::with('tienda', 'prioridad', 'tipoTraslado', 'tipoLabores')->find($id);
        if (!$solicitud) {
            return redirect()->route('solicitudes.index')->with('error', 'Solicitud no encontrada.');
        }
        return view('solicitudes.show', compact('solicitud'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_tienda' => 'required|exists:tiendas,id',
            'id_prioridad' => 'required|exists:prioridades,id',
            'id_tipo_traslado' => 'required|exists:tipo_traslados,id',
            'numero_ticket' => 'required|string|max:255',
            'imagen_solicitud_path' => 'nullable|image|max:2048',
            'id_tipolabores' => 'required|exists:tipolabores,id',
            'estado' => 'required|in:SOLICITADO,EN PROCESO,FINALIZADO,CERRADO',
        ]);

        if ($request->hasFile('imagen_solicitud_path')) {
            $path = $request->file('imagen_solicitud_path')->store('solicitudes', 'public');
            $validatedData['imagen_solicitud_path'] = $path;
        }

        Solicitud::create($validatedData);
        return redirect()->route('solicitudes.index')->with('success', 'Solicitud creada con éxito.');
    }

    public function destroy($id)
    {
        $solicitud = Solicitud::find($id);
        if (!$solicitud) {
            return redirect()->route('solicitudes.index')->with('error', 'Solicitud no encontrada.');
        }

        $solicitud->delete();
        return redirect()->route('solicitudes.index')->with('success', 'Solicitud eliminada con éxito.');
    }

    public function update(Request $request, $id)
{
    $solicitud = Solicitud::findOrFail($id);

    if (Auth::user()->role !== 'administrador') {
        return redirect()->route('solicitudes.index')->with('error', 'No tienes permisos para realizar esta acción.');
    }

    $request->validate([
        'estado' => 'required|in:SOLICITADO,EN PROCESO,FINALIZADO,CERRADO',
    ]);

    $solicitud->estado = $request->estado;
    $solicitud->save();

    return redirect()->route('solicitudes.index')->with('success', 'Estado actualizado con éxito.');
}

}
