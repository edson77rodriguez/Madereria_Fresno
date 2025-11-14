<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    use VerifiesEmails;

    /**
     * Donde redirigir a los usuarios después de la verificación.
     *
     * @var string
     */
    protected $redirectTo = '/home'; // Redirige al home por defecto

    /**
     * Obtiene la ruta de redirección después de la verificación.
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
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}