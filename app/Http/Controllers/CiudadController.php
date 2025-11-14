<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Estado;
use Illuminate\Http\Request;

class CiudadController extends Controller
{
    /**
     * Muestra una lista de todas las ciudades.
     */
    public function index()
    {
        $ciudades = Ciudad::with('estado')->get();
        $estados = Estado::all(); // Para el formulario
        return view('admin.localizacion.ciudades.index', compact('ciudades', 'estados'));
    }

    /**
     * Almacena una nueva ciudad.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:ciudades,nombre',
            'id_estado' => 'required|exists:estados,id_estado',
        ]);

        Ciudad::create($request->all());

        return redirect()->route('admin.ciudades.index')
                         ->with('success', 'Ciudad creada exitosamente.');
    }

    /**
     * Actualiza una ciudad.
     */
    public function update(Request $request, Ciudad $ciudad)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:ciudades,nombre,' . $ciudad->id_ciudad . ',id_ciudad',
            'id_estado' => 'required|exists:estados,id_estado',
        ]);

        $ciudad->update($request->all());

        return redirect()->route('admin.ciudades.index')
                         ->with('success', 'Ciudad actualizada exitosamente.');
    }

    /**
     * Elimina una ciudad.
     */
    public function destroy(Ciudad $ciudad)
    {
        $ciudad->delete();

        return redirect()->route('admin.ciudades.index')
                         ->with('success', 'Ciudad eliminada exitosamente.');
    }
}