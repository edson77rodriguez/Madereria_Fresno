<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\{Usuario, Direccion, Pedido, Pais, Estado, Ciudad};

class ClienteController extends Controller
{
    public function perfil()
    {
        $user = Auth::user();

        // Cargar las relaciones del usuario para optimizar las consultas
        $user->load('direcciones.ciudad.estado.pais', 'pedidos.detallesPedido.producto', 'pedidos.estadoPedido');
        
        // Obtener los datos de localización para los menús desplegables del formulario
        $paises = Pais::all();
        $estados = Estado::all();
        $ciudades = Ciudad::all();

        return view('cliente.perfil', compact('user', 'paises', 'estados', 'ciudades'));
    }
     public function updateTelefono(Request $request)
    {
        $request->validate([
            'telefono' => 'required|string|max:20',
        ]);
        
        $user = Auth::user();
        $user->telefono = $request->telefono;
        $user->save();

        return back()->with('success', 'Teléfono actualizado con éxito.');
    }
}