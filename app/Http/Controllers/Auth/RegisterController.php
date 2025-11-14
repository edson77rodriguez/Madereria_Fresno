<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario; // Cambiado a 'Usuario' para ser consistente con la tabla
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Donde redirigir a los usuarios después de registrarse.
     * En este caso, asumimos que deben esperar la aprobación del admin.
     * Podrías redirigirlos a una página de confirmación.
     */
    protected function redirectTo()
    {
        return '/home'; // Redirige a la página de inicio
    }

    /**
     * Muestra el formulario de registro con los roles disponibles.
     */
    public function showRegistrationForm()
    {
        // Excluye el rol 'Administrador' (asumiendo que el nombre del rol es 'Administrador')
        $roles = Rol::where('nombre', '!=', 'administrador')->get();
        return view('auth.register', compact('roles'));
    }

    /**
     * Valida los datos del registro.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:20'],
            'correo_electronico' => ['required', 'string', 'email', 'max:255', 'unique:usuarios'],
            'contrasena' => ['required', 'string', 'min:8', 'confirmed'],
            'id_rol' => ['required', 'exists:roles,id_rol'],
        ]);
    }

    /**
     * Crea un nuevo registro en la base de datos después de la validación.
     */
    protected function create(array $data)
    {
        return Usuario::create([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'correo_electronico' => $data['correo_electronico'],
            'contrasena' => Hash::make($data['contrasena']),
            'telefono' => $data['telefono'],
            'aprobado' => true, // Para nuevos registros de clientes. Si quieres que el admin los apruebe, cámbialo a 'false'
            'id_rol' => $data['id_rol'],
        ]);
    }
}