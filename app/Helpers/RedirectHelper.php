<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

class RedirectHelper 
{
    public static function getDashboardRoute($rolNombre) 
    {
        // Convertimos el rol a minúsculas para evitar errores de case-sensitivity
        $rolNombre = strtolower($rolNombre);

        switch ($rolNombre) {
            case 'administrador':
                return route('admin.dashboard');
            case 'empleado':
                return route('empleado.dashboard');
            case 'cliente':
                return route('cliente.perfil');
            default:
                return route('welcome'); // Redirigimos a la página de inicio por defecto
        }
    }
}