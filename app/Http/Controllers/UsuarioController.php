<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Usuario, Rol, Carrito};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    /**
     * Muestra una lista de todos los usuarios y el formulario.
     */
   public function index()
{
    $usuarios = Usuario::with('rol')->get();
    $roles = Rol::where('nombre', '!=', 'Administrador')->get();
    return view('admin.usuarios.index', compact('usuarios', 'roles'));
}

    /**
     * Almacena un nuevo usuario en la base de datos.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo_electronico' => 'required|string|email|max:255|unique:usuarios',
            'telefono' => 'required|string|max:20',
            'contrasena' => 'required|string|min:8|confirmed',
        ]);

        Usuario::create([
            'nombre' => $validatedData['nombre'],
            'apellido' => $validatedData['apellido'],
            'correo_electronico' => $validatedData['correo_electronico'],
            'contrasena' => Hash::make($validatedData['contrasena']),
            'telefono' => $validatedData['telefono'],
            // Asumimos un rol por defecto para los usuarios creados desde el admin
            'id_rol' => 3, // ID del rol 'cliente'
        ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }
    
    /**
     * Muestra el formulario para editar un usuario.
     * Esta funcionalidad se integraría en la vista principal con un modal.
     */
    public function edit(Usuario $usuario)
    {
        return response()->json($usuario);
    }
    
    /**
     * Actualiza un usuario en la base de datos.
     */
    public function update(Request $request, $id)
{
    $usuario = Usuario::findOrFail($id);

    $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'telefono' => 'required|string|max:20',
        // Si quieres permitir actualizar correo y rol, agrega aquí
        // 'correo_electronico' => 'required|email|max:255|unique:usuarios,correo_electronico,' . $id,
        // 'id_rol' => 'required|exists:roles,id_rol',
    ]);

    $usuario->nombre = $request->nombre;
    $usuario->apellido = $request->apellido;
    $usuario->telefono = $request->telefono;
    // $usuario->correo_electronico = $request->correo_electronico;
    // $usuario->id_rol = $request->id_rol;
    $usuario->save();

    return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado correctamente');
}

    /**
     * Elimina un usuario de la base de datos.
     */
    public function destroy(Usuario $usuario)
    {
        $usuario->delete();

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
    }
     public function mostrarCarrito()
    {
        $carritoItems = Carrito::where('id_usuario', Auth::id())
                                ->with('producto')
                                ->get();
        return view('cliente.carrito', compact('carritoItems'));
    }
}