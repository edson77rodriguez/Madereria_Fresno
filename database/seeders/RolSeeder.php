<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'id_rol' => 1,
                'nom_rol' => 'Administrador',
            ],
            [
                'id_rol' => 2,
                'nom_rol' => 'Jefe',
            ],
            [
                'id_rol' => 3,
                'nom_rol' => 'Empleado',
            ],
        ]);
    }
}
