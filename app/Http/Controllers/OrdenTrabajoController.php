<?php
namespace App\Http\Controllers;

use App\Models\OrdenTrabajo;
use App\Models\Solicitud;
use App\Models\Tienda;
use App\Models\Prioridad;
use App\Models\TipoTraslado;
use App\Models\Tecnico;
use App\Models\Tipolabore;
use Illuminate\Http\Request;

class OrdenTrabajoController extends Controller
{
    public function index()
    {
        $ordenesTrabajo = OrdenTrabajo::with('solicitud', 'tienda', 'prioridad', 'tipoTraslado', 'tecnico', 'tipolabor')->get();
        return view('orden_trabajo.index', compact('ordenesTrabajo'));
    }

    public function create()
    {
        $solicitudes = Solicitud::all();
        $tiendas = Tienda::all();
        $prioridades = Prioridad::all();
        $tipoTraslados = TipoTraslado::all();
        $tecnicos = Tecnico::all();
        $tipolabores = Tipolabore::all();

        return view('orden_trabajo.create', compact('solicitudes', 'tiendas', 'prioridades', 'tipoTraslados', 'tecnicos', 'tipolabores'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'solicitud_id' => 'required|exists:solicitudes,id_solicitud',
            'tienda_id' => 'required|exists:tiendas,id',
            'prioridad_id' => 'required|exists:prioridades,id',
            'tipo_traslado_id' => 'required|exists:tipo_traslados,id',
            'tecnico_id' => 'required|exists:tecnicos,id_tecnico',
            'tipolabor_id' => 'required|exists:tipolabores,id',
            'estado' => 'required|in:SOLICITADO,EN PROCESO,FINALIZADO,CERRADO',
        ]);

        // Get data from related Solicitud
        $solicitud = Solicitud::find($request->solicitud_id);
        $validatedData['numero_ticket'] = $solicitud->numero_ticket;
        $validatedData['imagen_solicitud_path'] = $solicitud->imagen_solicitud_path;

        OrdenTrabajo::create($validatedData);

        return redirect()->route('orden_trabajo.index')->with('success', 'Orden de Trabajo creada con éxito.');
    }

    public function show($id)
    {
        $ordenTrabajo = OrdenTrabajo::with('solicitud', 'tienda', 'prioridad', 'tipoTraslado', 'tecnico', 'tipolabor')->find($id);
        return view('orden_trabajo.show', compact('ordenTrabajo'));
    }

    public function edit($id)
    {
        $ordenTrabajo = OrdenTrabajo::find($id);
        $solicitudes = Solicitud::all();
        $tiendas = Tienda::all();
        $prioridades = Prioridad::all();
        $tipoTraslados = TipoTraslado::all();
        $tecnicos = Tecnico::all();
        $tipolabores = Tipolabore::all();

        return view('orden_trabajo.edit', compact('ordenTrabajo', 'solicitudes', 'tiendas', 'prioridades', 'tipoTraslados', 'tecnicos', 'tipolabores'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'solicitud_id' => 'required|exists:solicitudes,id_solicitud',
            'tienda_id' => 'required|exists:tiendas,id',
            'prioridad_id' => 'required|exists:prioridades,id',
            'tipo_traslado_id' => 'required|exists:tipo_traslados,id',
            'tecnico_id' => 'required|exists:tecnicos,id_tecnico',
            'tipolabor_id' => 'required|exists:tipolabores,id',
            'estado' => 'required|in:SOLICITADO,EN PROCESO,FINALIZADO,CERRADO',
        ]);

        $ordenTrabajo = OrdenTrabajo::find($id);

        // Get data from related Solicitud
        $solicitud = Solicitud::find($request->solicitud_id);
        $validatedData['numero_ticket'] = $solicitud->numero_ticket;
        $validatedData['imagen_solicitud_path'] = $solicitud->imagen_solicitud_path;

        $ordenTrabajo->update($validatedData);

        return redirect()->route('orden_trabajo.index')->with('success', 'Orden de Trabajo actualizada con éxito.');
    }

    public function destroy($id)
    {
        $ordenTrabajo = OrdenTrabajo::find($id);
        $ordenTrabajo->delete();

        return redirect()->route('orden_trabajo.index')->with('success', 'Orden de Trabajo eliminada con éxito.');
    }
}
