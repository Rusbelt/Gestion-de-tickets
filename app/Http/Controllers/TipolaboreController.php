<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tipolabore;

class TipolaboreController extends Controller
{
    public function index()
    {
        $tipolabores = Tipolabore::all();
        return view('tipolabores.index', compact('tipolabores'));
    }

    public function create()
    {
        return view('tipolabores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        Tipolabore::create($request->all());
        return redirect()->route('tipolabores.index')->with('success', 'Tipo de Labor creada exitosamente.');
    }

    public function edit(Tipolabore $tipolabore)
    {
        return view('tipolabores.edit', compact('tipolabore'));
    }

    public function update(Request $request, Tipolabore $tipolabore)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        $tipolabore->update($request->all());
        return redirect()->route('tipolabores.index')->with('success', 'Tipo de Labor actualizada exitosamente.');
    }

    public function destroy(Tipolabore $tipolabore)
    {
        $tipolabore->delete();
        return redirect()->route('tipolabores.index')->with('success', 'Tipo de Labor eliminada exitosamente.');
    }
}
