<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{Rol, Usuario, Pais, Estado, Ciudad, EstadoPedido}; // Asegúrate de que los nombres de tus modelos sean correctos

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Insertar roles
        $roles = [
            'administrador',
            'empleado',
            'cliente',
        ];

        foreach ($roles as $role) {
            Rol::firstOrCreate(['nombre' => $role]);
        }
        
        $adminRol = Rol::where('nombre', 'administrador')->first();

        // 2. Insertar usuario administrador
        Usuario::firstOrCreate(
            ['correo_electronico' => 'f.guadarrama@madereriaelfresno.com'],
            [
                'nombre' => 'Fernando',
                'apellido' => 'Guadarrama',
                'telefono' => '527262137434',
                'contrasena' => Hash::make('12345678'),
                'aprobado' => true,
                'id_rol' => $adminRol->id_rol,
            ]
        );

        // 3. Insertar país, estados y ciudades principales
        $paisMexico = Pais::firstOrCreate(['nombre' => 'México']);

        $estadosMexico = [
            'Estado de México',
            'Ciudad de México',
            'Morelos',
            'Guerrero',
            'Michoacán',
            'Puebla',
        ];

        foreach ($estadosMexico as $estadoNombre) {
            $estado = Estado::firstOrCreate(
                ['nombre' => $estadoNombre, 'id_pais' => $paisMexico->id_pais]
            );

            // Ciudades específicas para cada estado, cerca de Valle de Bravo
            $ciudades = [];
            if ($estadoNombre === 'Estado de México') {
                $ciudades = ['Valle de Bravo', 'Toluca', 'Metepec', 'Ixtapan de la Sal'];
            } elseif ($estadoNombre === 'Ciudad de México') {
                $ciudades = ['Cuajimalpa', 'Álvaro Obregón', 'Benito Juárez'];
            } elseif ($estadoNombre === 'Morelos') {
                $ciudades = ['Cuernavaca', 'Tepoztlán'];
            } elseif ($estadoNombre === 'Guerrero') {
                $ciudades = ['Taxco'];
            } elseif ($estadoNombre === 'Michoacán') {
                $ciudades = ['Zitácuaro', 'Tlalpujahua'];
            } elseif ($estadoNombre === 'Puebla') {
                $ciudades = ['Puebla', 'Atlixco'];
            }

            foreach ($ciudades as $ciudadNombre) {
                Ciudad::firstOrCreate(
                    ['nombre' => $ciudadNombre, 'id_estado' => $estado->id_estado]
                );
            }
        }
        
        // 4. Insertar estados de pedido
        $estadosPedido = [
            'pendiente',
            'en proceso',
            'completo',
        ];

        foreach ($estadosPedido as $estadoPedido) {
            EstadoPedido::firstOrCreate(['nombre' => $estadoPedido]);
        }
    }
}