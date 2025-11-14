<?php

namespace App\Http\Controllers;

use App\Models\Pais;
use Illuminate\Http\Request;

class PaisController extends Controller
{
    /**
     * Muestra una lista de todos los países.
     */
    public function index()
    {
        $paises = Pais::all();
        return view('admin.localizacion.paises.index', compact('paises'));
    }

    /**
     * Almacena un nuevo país.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:paises,nombre',
        ]);

        Pais::create($request->all());

        return redirect()->route('admin.paises.index')
                         ->with('success', 'País creado exitosamente.');
    }

    /**
     * Actualiza un país.
     */
    public function update(Request $request, Pais $pais)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:paises,nombre,' . $pais->id_pais . ',id_pais',
        ]);

        $pais->update($request->all());

        return redirect()->route('admin.paises.index')
                         ->with('success', 'País actualizado exitosamente.');
    }

    /**
     * Elimina un país.
     */
    public function destroy(Pais $pais)
    {
        $pais->delete();

        return redirect()->route('admin.paises.index')
                         ->with('success', 'País eliminado exitosamente.');
    }
}