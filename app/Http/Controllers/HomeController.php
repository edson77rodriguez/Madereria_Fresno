<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Muestra la pantalla de inicio (landing page)
     */
    public function index()
    {
        return view('home'); // O la vista que uses para tu página principal
    }

    /**
     * Muestra la pantalla de acceso (login/register)
     */
    public function access()
    {
        return view('access');
    }
}