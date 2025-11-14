<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Usuario, Pedido, Producto};
use Carbon\Carbon;
class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->rol) {
            return redirect('/home');
        }

        $rolNombre = $user->rol->nombre;

        // Inicializamos la variable $estadisticas fuera del switch
        $estadisticas = [];

        switch ($rolNombre) {
            case 'administrador':
                $estadisticas = $this->obtenerEstadisticasAdmin();
                return view('admin.dashboard', ['user' => $user, 'estadisticas' => $estadisticas]);
            case 'empleado':
                // Aquí, el empleado no necesita las estadísticas del admin.
                // Podrías pasar datos específicos para el empleado si los tienes.
                return view('empleado.dashboard', ['user' => $user]);
            default:
                return redirect('/home');
        }
    }

    private function obtenerEstadisticasAdmin()
    {
        $ventasHoy = Pedido::whereHas('estadoPedido', function ($query) {
            $query->where('nombre', 'completo');
        })
        ->whereDate('created_at', Carbon::today())
        ->sum('total');

        $pedidosPendientes = Pedido::whereHas('estadoPedido', function ($query) {
            $query->where('nombre', 'pendiente');
        })->count();

        $totalProductos = Producto::sum('inventario');

        $totalClientes = Usuario::whereHas('rol', function ($query) {
            $query->where('nombre', 'cliente');
        })->count();

        return [
            'ventasHoy' => $ventasHoy,
            'pedidosPendientes' => $pedidosPendientes,
            'totalProductos' => $totalProductos,
            'totalClientes' => $totalClientes,
        ];
    }
}