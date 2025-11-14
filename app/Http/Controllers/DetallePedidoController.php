<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetallePedido;

class DetallePedidoController extends Controller
{
    /**
     * Muestra una lista de todos los detalles de pedido.
     * Este método es de solo lectura para el administrador.
     */
    public function index()
    {
        $detalles = DetallePedido::with(['pedido', 'producto'])->get();
        return view('admin.detalles_pedido.index', compact('detalles'));
    }

    /**
     * Muestra los detalles de un pedido específico en formato JSON.
     * Este método es útil para cargar información en un modal.
     */
    public function show(DetallePedido $detallePedido)
    {
        // Carga las relaciones para obtener información completa
        $detallePedido->load(['pedido', 'producto']);
        
        return response()->json($detallePedido);
    }
}