<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Pais, Estado, Ciudad};

class LocalizacionController extends Controller
{
    /**
     * Muestra la vista principal con todas las tablas.
     */
    public function index()
    {
        $paises = Pais::all();
        $estados = Estado::with('pais')->get();
        $ciudades = Ciudad::with('estado.pais')->get();

        return view('admin.localizacion.index', compact('paises', 'estados', 'ciudades'));
    }

    /**
     * Almacena un nuevo país.
     */
    public function storePais(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:paises,nombre',
        ]);
        Pais::create($request->all());
        return redirect()->route('admin.localizacion.index')->with('success', 'País creado exitosamente.');
    }

    /**
     * Almacena un nuevo estado.
     */
    public function storeEstado(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:estados,nombre',
            'id_pais' => 'required|exists:paises,id_pais',
        ]);
        Estado::create($request->all());
        return redirect()->route('admin.localizacion.index')->with('success', 'Estado creado exitosamente.');
    }

    /**
     * Almacena una nueva ciudad.
     */
    public function storeCiudad(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:ciudades,nombre',
            'id_estado' => 'required|exists:estados,id_estado',
        ]);
        Ciudad::create($request->all());
        return redirect()->route('admin.localizacion.index')->with('success', 'Ciudad creada exitosamente.');
    }

    /**
     * Elimina un país.
     */
    public function destroyPais(Pais $pais)
    {
        $pais->delete();
        return redirect()->route('admin.localizacion.index')->with('success', 'País eliminado exitosamente.');
    }

    /**
     * Elimina un estado.
     */
    public function destroyEstado(Estado $estado)
    {
        $estado->delete();
        return redirect()->route('admin.localizacion.index')->with('success', 'Estado eliminado exitosamente.');
    }

    /**
     * Elimina una ciudad.
     */
    public function destroyCiudad(Ciudad $ciudad)
    {
        $ciudad->delete();
        return redirect()->route('admin.localizacion.index')->with('success', 'Ciudad eliminada exitosamente.');
    }
}