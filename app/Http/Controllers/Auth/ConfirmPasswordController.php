<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;
use Illuminate\Support\Facades\Auth;

class ConfirmPasswordController extends Controller
{
    use ConfirmsPasswords;

    /**
     * Donde redirigir a los usuarios cuando la URL de destino falla.
     *
     * @var string
     */
    protected $redirectTo = '/home'; // Redirige al home por defecto

    /**
     * Obtiene la ruta de redirección después de la confirmación de la contraseña.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $user = Auth::user();

        if ($user && $user->rol) {
            $rolNombre = $user->rol->nombre;

            switch ($rolNombre) {
                case 'administrador':
                    return '/admin/dashboard';
                case 'empleado':
                    return '/empleado/dashboard';
                case 'cliente':
                    return '/cliente/perfil';
                default:
                    return $this->redirectTo;
            }
        }
        return $this->redirectTo;
    }

    public function __construct()
    {
        $this->middleware('auth');
    }
}