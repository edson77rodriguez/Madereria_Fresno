<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\{Producto, Categoria, Carrito};

class TiendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with('categoria');

        if ($request->has('categoria') && $request->categoria !== 'all') {
            $query->whereHas('categoria', function ($q) use ($request) {
                $q->where('slug', $request->categoria);
            });
        }
        
        if ($request->has('search')) {
            $query->where('nombre', 'like', '%' . $request->search . '%');
        }
        
        $productos = $query->paginate(12);

        $categorias = Categoria::all();
        
        return view('tienda.index', compact('productos', 'categorias'));
    }

    /**
     * Muestra la vista de un producto para la vista rápida.
     */
   public function show(Producto $producto)
{
    $producto->load('categoria'); // Carga la relación de categoría
    
    // Retorna una vista en lugar de JSON
    if(request()->ajax()) {
        return view('partials.producto_modal', compact('producto'));
    }
    
    return view('productos.show', compact('producto'));
}
    
    public function agregarAlCarrito(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Debes iniciar sesión para agregar productos.'], 401);
        }

        $request->validate([
            'id_producto' => 'required|exists:productos,id_producto',
            'cantidad' => 'required|integer|min:1',
        ]);
        
       $item = Carrito::where('id_usuario', Auth::id())
                        ->where('id_producto', $request->id_producto)
                        ->first();

        if ($item) {
            $item->cantidad += $request->cantidad;
            $item->save();
        } else {
            Carrito::create([
                'id_usuario' => Auth::id(),
                'id_producto' => $request->id_producto,
                'cantidad' => $request->cantidad,
            ]);
        }
        
        return response()->json([
            'message' => 'Producto agregado al carrito con éxito!',
            'cartCount' => Auth::user()->carrito()->sum('cantidad')
        ], 200);
    }
}