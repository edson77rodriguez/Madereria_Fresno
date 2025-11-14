<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Pedido, Usuario, EstadoPedido, DetallePedido};

class PedidoController extends Controller
{
    /**
     * Muestra una lista de todos los pedidos.
     * Esta es la vista principal que contendrá la tabla de pedidos.
     */
    public function index()
    {
        $pedidos = Pedido::with(['usuario', 'estadoPedido'])->get();
        return view('admin.pedidos.index', compact('pedidos'));
    }

    /**
     * Muestra los detalles de un pedido específico.
     */
    public function show(Pedido $pedido)
    {
        $pedido->load(['usuario', 'estadoPedido', 'detallesPedido.producto']);
        return response()->json($pedido);
    }
    
    /**
     * Actualiza el estado de un pedido en la base de datos.
     */
    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'id_estado_pedido' => 'required|exists:estados_pedido,id_estado_pedido',
        ]);

        $pedido->update(['id_estado_pedido' => $request->id_estado_pedido]);

        return redirect()->route('admin.pedidos.index')->with('success', 'Estado del pedido actualizado exitosamente.');
    }

    /**
     * Elimina un pedido y sus detalles asociados de la base de datos.
     */
    public function destroy(Pedido $pedido)
    {
        // Esto eliminará el pedido y sus detalles gracias al onDelete('cascade')
        $pedido->delete();
        
        return redirect()->route('admin.pedidos.index')->with('success', 'Pedido eliminado exitosamente.');
    }
}