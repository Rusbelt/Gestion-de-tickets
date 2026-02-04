<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoTraslado;

class TipoTrasladoController extends Controller
{
    public function index()
    {
        $traslados = TipoTraslado::all();
        return view('tipo_traslados.index', compact('traslados'));
    }

    public function create()
    {
        return view('tipo_traslados.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        TipoTraslado::create($request->all());

        return redirect()->route('tipo-traslados.index')
                         ->with('success', 'Tipo de Traslado creado exitosamente.');
    }

    public function edit($id)
    {
        $traslado = TipoTraslado::findOrFail($id);
        return view('tipo_traslados.edit', compact('traslado'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        $traslado = TipoTraslado::findOrFail($id);
        $traslado->update($request->all());

        return redirect()->route('tipo-traslados.index')
                         ->with('success', 'Tipo de Traslado actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $traslado = TipoTraslado::findOrFail($id);
        $traslado->delete();

        return redirect()->route('tipo-traslados.index')
                         ->with('success', 'Tipo de Traslado eliminado exitosamente.');
    }
}
