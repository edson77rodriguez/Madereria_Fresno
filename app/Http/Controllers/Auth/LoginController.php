<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\{Rol, Usuario};
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Exception;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'correo_electronico';
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $socialiteUser = Socialite::driver('google')->user();

            $findUser = Usuario::where('correo_electronico', $socialiteUser->getEmail())->first();
            $rolCliente = Rol::where('nombre', 'cliente')->first();

            if ($findUser) {
                Auth::login($findUser);
                return redirect()->intended($this->redirectPath());
            } else {
                $newUser = Usuario::create([
                    'nombre' => $socialiteUser->getName(),
                    'apellido' => 'N/A',
                    'correo_electronico' => $socialiteUser->getEmail(),
                    'contrasena' => null,
                    'telefono' => null,
                    'aprobado' => true,
                    // Asignar el rol de cliente, o null si no se encuentra
                    'id_rol' => $rolCliente ? $rolCliente->id_rol : null, 
                ]);
                Auth::login($newUser);
                return redirect()->intended($this->redirectPath());
            }

        } catch (Exception $e) {
            return redirect()->route('login')->withErrors(['google' => 'No se pudo iniciar sesión con Google.']);
        }
    }

    protected function redirectTo()
    {
        $user = auth()->user();

        // Si el usuario no tiene un rol asignado, lo redirigimos al home o le asignamos un rol por defecto.
        if (!$user || !$user->rol) {
            // Asignar rol por defecto y guardar
            $user->id_rol = 3; // Asignamos el rol 'cliente' con ID 3
            $user->save();
        }

        $rolNombre = $user->rol->nombre;

        switch ($rolNombre) {
            case 'administrador':
                return '/admin/dashboard';
            case 'empleado':
                return '/empleado/dashboard';
            case 'cliente':
                return '/cliente/perfil';
            default:
                return '/home';
        }
    }
}