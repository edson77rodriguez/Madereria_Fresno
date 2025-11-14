<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use App\Models\Pais;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    /**
     * Muestra una lista de todos los estados.
     */
    public function index()
    {
        $estados = Estado::with('pais')->get();
        $paises = Pais::all(); // Para el formulario
        return view('admin.localizacion.estados.index', compact('estados', 'paises'));
    }

    /**
     * Almacena un nuevo estado.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:estados,nombre',
            'id_pais' => 'required|exists:paises,id_pais',
        ]);

        Estado::create($request->all());

        return redirect()->route('admin.estados.index')
                         ->with('success', 'Estado creado exitosamente.');
    }

    /**
     * Actualiza un estado.
     */
    public function update(Request $request, Estado $estado)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:estados,nombre,' . $estado->id_estado . ',id_estado',
            'id_pais' => 'required|exists:paises,id_pais',
        ]);

        $estado->update($request->all());

        return redirect()->route('admin.estados.index')
                         ->with('success', 'Estado actualizado exitosamente.');
    }

    /**
     * Elimina un estado.
     */
    public function destroy(Estado $estado)
    {
        $estado->delete();

        return redirect()->route('admin.estados.index')
                         ->with('success', 'Estado eliminado exitosamente.');
    }
}