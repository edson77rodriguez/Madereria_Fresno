<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\{UsuarioController, CategoriaController, DashboardController, LocalizacionController, PedidoController, ProductoController, DetallePedidoController, ClienteController, DireccionController, TiendaController, CarritoController, HomeController};
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Este archivo es donde puedes registrar las rutas web para tu aplicación.
|
*/

// --- Rutas Públicas (sin autenticación) ---
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Rutas de autenticación por defecto de Laravel
Auth::routes();

// Rutas de Socialite para inicio de sesión con Google
Route::get('auth/google', [LoginController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [LoginController::class, 'handleGoogleCallback']);

// Rutas de la tienda y catálogo
Route::get('/tienda', [TiendaController::class, 'index'])->name('tienda.index');
Route::get('/tienda/categoria/{categoria?}', [TiendaController::class, 'index'])->name('tienda.categoria');
Route::get('/tienda/producto/{producto}', [TiendaController::class, 'show'])->name('tienda.productos.show');
Route::middleware('auth')->group(function () {
    Route::post('/carrito/agregar', [TiendaController::class, 'agregarAlCarrito'])->name('carrito.agregar');
});
Route::get('/productos/{producto}', [TiendaController::class, 'show'])
     ->name('productos.show');

// --- Rutas Protegidas (Requieren autenticación) ---
Route::middleware(['auth'])->group(function () {
    
    // Redirección principal del Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Rutas del panel de administración (admin)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('usuarios', UsuarioController::class)->names('usuarios');
        Route::resource('categorias', CategoriaController::class)->names('categorias');
        Route::resource('productos', ProductoController::class)->names('productos');
        Route::resource('pedidos', PedidoController::class)->except(['create', 'store', 'edit'])->names('pedidos');
        
        // Rutas de la gestión de localización
        Route::get('localizacion', [LocalizacionController::class, 'index'])->name('localizacion.index');
        Route::post('localizacion/paises', [LocalizacionController::class, 'storePais'])->name('paises.store');
        Route::delete('localizacion/paises/{pais}', [LocalizacionController::class, 'destroyPais'])->name('paises.destroy');
        Route::post('localizacion/estados', [LocalizacionController::class, 'storeEstado'])->name('estados.store');
        Route::delete('localizacion/estados/{estado}', [LocalizacionController::class, 'destroyEstado'])->name('estados.destroy');
        Route::post('localizacion/ciudades', [LocalizacionController::class, 'storeCiudad'])->name('ciudades.store');
        Route::delete('localizacion/ciudades/{ciudad}', [LocalizacionController::class, 'destroyCiudad'])->name('ciudades.destroy');

        // Rutas de solo lectura para detalles de pedido
        Route::get('detalles-pedido', [DetallePedidoController::class, 'index'])->name('detalles_pedido.index');
        Route::get('detalles-pedido/{detallePedido}', [DetallePedidoController::class, 'show'])->name('detalles_pedido.show');
    });

    // Rutas del panel de empleados
    Route::get('/empleado/dashboard', function () {
        return view('empleado.dashboard');
    })->name('empleado.dashboard');

    // Rutas del panel de clientes y del carrito
    Route::get('/cliente/perfil', [ClienteController::class, 'perfil'])->name('cliente.perfil');
    Route::post('/cliente/direcciones', [DireccionController::class, 'store'])->name('cliente.direcciones.store');
    Route::post('/cliente/update-telefono', [ClienteController::class, 'updateTelefono'])->name('cliente.update.telefono');
    
    // Rutas del carrito de compras
    Route::post('/carrito/agregar', [TiendaController::class, 'agregarAlCarrito'])->name('carrito.agregar');
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/confirmar', [CarritoController::class, 'confirmarPedido'])->name('pedido.confirmar');
    Route::put('/carrito/actualizar', [CarritoController::class, 'actualizarCantidad'])->name('carrito.actualizar');
        Route::delete('/carrito/eliminar/{item}', [CarritoController::class, 'eliminarProducto'])->name('carrito.eliminar');
});

// Rutas de Home Controller (si es necesario)
Route::get('/home', [HomeController::class, 'index'])->name('home');

