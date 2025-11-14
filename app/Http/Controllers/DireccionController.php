<?php

namespace App\Http\Controllers;

use App\Models\{Pais, Estado, Ciudad, Direccion};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DireccionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'calle' => 'required|string|max:255',
            'codigo_postal' => 'required|string|max:10',
            'id_pais' => 'required|exists:paises,id_pais',
            'id_estado' => 'required|exists:estados,id_estado',
            'id_ciudad' => 'required|exists:ciudades,id_ciudad',
        ]);

        $direccion = new Direccion($request->all());
        $direccion->id_usuario = Auth::id(); // Asigna la dirección al usuario autenticado
        $direccion->save();

        return back()->with('success', 'Dirección guardada exitosamente.');
    }
}