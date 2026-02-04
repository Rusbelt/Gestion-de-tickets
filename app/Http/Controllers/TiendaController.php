<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tienda;

class TiendaController extends Controller
{
    public function index()
    {
        $tiendas = Tienda::all();
        return view('tiendas.index', compact('tiendas'));
    }

    public function create()
    {
        return view('tiendas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'marca' => 'required',
            'codigo' => 'required',
            'descripcion' => 'required',
            'direccion' => 'required',
            'provincia' => 'required',
            'distrito' => 'required',
        ]);

        Tienda::create($request->all());
        return redirect()->route('tiendas.index')->with('success', 'Tienda creada con éxito.');
    }

    public function show(Tienda $tienda)
    {
        return view('tiendas.show', compact('tienda'));
    }

    public function edit(Tienda $tienda)
    {
        return view('tiendas.edit', compact('tienda'));
    }

    public function update(Request $request, Tienda $tienda)
    {
        $request->validate([
            'marca' => 'required',
            'codigo' => 'required',
            'descripcion' => 'required',
            'direccion' => 'required',
            'provincia' => 'required',
            'distrito' => 'required',
        ]);

        $tienda->update($request->all());
        return redirect()->route('tiendas.index')->with('success', 'Tienda actualizada con éxito.');
    }

    public function destroy(Tienda $tienda)
    {
        $tienda->delete();
        return redirect()->route('tiendas.index')->with('success', 'Tienda eliminada con éxito.');
    }
}
