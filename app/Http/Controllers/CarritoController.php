<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Carrito, Pedido, DetallePedido, EstadoPedido, Direccion};
use Illuminate\Support\Facades\DB;
use Exception;

class CarritoController extends Controller
{
    /**
     * Muestra el contenido del carrito de compras.
     */
     public function index()
    {
        $user = Auth::user();
        $user->load('direcciones'); // Cargamos las direcciones del usuario

        $carritoItems = Carrito::where('id_usuario', $user->id_usuario)
                                ->with('producto')
                                ->get();
                                
        $total = $carritoItems->sum(function ($item) {
            return $item->cantidad * $item->producto->precio;
        });

        return view('tienda.carrito', compact('carritoItems', 'total', 'user'));
    }

    /**
     * Procesa la confirmación del pedido y lo guarda en la base de datos.
     */
    public function confirmarPedido(Request $request)
    {
        try {
            DB::beginTransaction();

            $usuario = Auth::user();
            $carritoItems = Carrito::where('id_usuario', $usuario->id_usuario)
                                    ->with('producto')
                                    ->get();

            if ($carritoItems->isEmpty()) {
                return redirect()->route('carrito.index')->with('error', 'El carrito está vacío.');
            }

            // Validar que el usuario tenga un teléfono y una dirección seleccionada
            $request->validate([
                'id_direccion' => 'required|exists:direcciones,id_direccion',
            ]);
            
            // Si el usuario no tiene teléfono, usamos el del formulario
            $telefono = $request->input('telefono') ?? $usuario->telefono;
            if (!$telefono) {
                 return redirect()->route('carrito.index')->with('error', 'Debes proporcionar un número de teléfono.');
            }

            // 1. Crear el nuevo pedido
            $totalPedido = $carritoItems->sum(function ($item) {
                return $item->cantidad * $item->producto->precio;
            });

            $estadoPendiente = EstadoPedido::where('nombre', 'pendiente')->firstOrFail();

            $pedido = Pedido::create([
                'total' => $totalPedido,
                'id_usuario' => $usuario->id_usuario,
                'id_estado_pedido' => $estadoPendiente->id_estado_pedido,
            ]);

            // 2. Mover los productos del carrito a detalles_pedido
            foreach ($carritoItems as $item) {
                DetallePedido::create([
                    'id_pedido' => $pedido->id_pedido,
                    'id_producto' => $item->id_producto,
                    'cantidad' => $item->cantidad,
                    'precio_compra' => $item->producto->precio,
                ]);
            }

            // 3. Vaciar el carrito
            Carrito::where('id_usuario', $usuario->id_usuario)->delete();

            DB::commit();

            // 4. Preparar el mensaje para WhatsApp
            $direccion = Direccion::with('ciudad.estado.pais')->find($request->id_direccion);
            
            $productos = $carritoItems->map(function ($item) {
                return " - {$item->producto->nombre} (x{$item->cantidad}) - Subtotal: $" . number_format($item->cantidad * $item->producto->precio, 2);
            })->implode("\n");

            $mensaje = "¡Hola, Maderería el Fresno!\n\n" .
                       "Me gustaría confirmar mi pedido:\n" .
                       "ID de Pedido: {$pedido->id_pedido}\n" .
                       "Nombre del cliente: {$usuario->nombre} {$usuario->apellido}\n" .
                       "Teléfono de contacto: {$telefono}\n\n" .
                       "Dirección de entrega:\n" .
                       "Calle: {$direccion->calle}\n" .
                       "Ciudad: {$direccion->ciudad->nombre}, {$direccion->estado->nombre}, {$direccion->pais->nombre}\n" .
                       "Código Postal: {$direccion->codigo_postal}\n\n" .
                       "Detalles del pedido:\n" .
                       $productos . "\n\n" .
                       "Total del pedido: $" . number_format($pedido->total, 2) . "\n\n" .
                       "Espero tu confirmación para coordinar el proceso de pago y entrega. ¡Gracias!";

            $urlWhatsApp = "https://wa.me/527226367194?text=" . urlencode($mensaje);
            return redirect()->to($urlWhatsApp);

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('carrito.index')->with('error', 'Hubo un error al procesar tu pedido. Por favor, inténtalo de nuevo.');
        }
    }
      public function actualizarCantidad(Request $request)
    {
        $request->validate([
            'id_carrito' => 'required|exists:carrito,id_carrito',
            'cantidad' => 'required|integer|min:1|max:99', // Puedes ajustar el máximo
        ]);

        $item = Carrito::where('id_usuario', Auth::id())
                        ->where('id_carrito', $request->id_carrito)
                        ->firstOrFail();

        $item->cantidad = $request->cantidad;
        $item->save();

        // Calcular el nuevo subtotal del ítem y el total del carrito
        $subtotal = $item->cantidad * $item->producto->precio;
        $total = Carrito::where('id_usuario', Auth::id())
                         ->get()->sum(function ($item) {
                             return $item->cantidad * $item->producto->precio;
                         });

        return response()->json([
            'success' => true,
            'message' => 'Cantidad actualizada.',
            'subtotal' => number_format($subtotal, 2),
            'total' => number_format($total, 2)
        ]);
    }
      public function eliminarProducto(Carrito $item)
    {
        if ($item->id_usuario !== Auth::id()) {
            return response()->json(['message' => 'No tienes permiso para realizar esta acción.'], 403);
        }

        $item->delete();
        
        $total = Carrito::where('id_usuario', Auth::id())
                         ->get()->sum(function ($item) {
                             return $item->cantidad * $item->producto->precio;
                         });

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado del carrito.',
            'total' => number_format($total, 2)
        ]);
    }
}