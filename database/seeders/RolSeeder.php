<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('roles_usuarios')->insert([
            ['id_rol' => 1, 'nombre_rol' => 'admin',   'descripcion' => 'Administrador del sitio'],
            ['id_rol' => 2, 'nombre_rol' => 'cliente', 'descripcion' => 'Usuario común de la tienda'],
        ]);
    }
}
