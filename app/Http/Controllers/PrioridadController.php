<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prioridad;

class PrioridadController extends Controller
{
    public function index()
    {
        $prioridades = Prioridad::all();
        return view('prioridades.index', compact('prioridades'));
    }

    public function create()
    {
        return view('prioridades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        Prioridad::create($request->all());

        return redirect()->route('prioridades.index')
                         ->with('success', 'Prioridad creada exitosamente.');
    }

    public function edit($id)
    {
        $prioridad = Prioridad::findOrFail($id);
        return view('prioridades.edit', compact('prioridad'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        $prioridad = Prioridad::findOrFail($id);
        $prioridad->update($request->all());

        return redirect()->route('prioridades.index')
                         ->with('success', 'Prioridad actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $prioridad = Prioridad::findOrFail($id);
        $prioridad->delete();

        return redirect()->route('prioridades.index')
                         ->with('success', 'Prioridad eliminada exitosamente.');
    }
}
