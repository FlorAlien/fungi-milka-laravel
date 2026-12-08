<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Primero las tablas maestras: users tiene foreign keys hacia ellas,
        //    así que tienen que existir antes de crear cualquier usuario.
        $this->call([
            RolSeeder::class,
            EstadoSeeder::class,
            ImagenSeeder::class,
            EstadoUsuarioSeeder::class,
        ]);

        // 2) Usuarios de prueba (la contraseña se hashea sola por el cast 'hashed' del modelo User)
        User::create([
            'name'              => 'admin',
            'name_complete'     => 'Administrador',
            'email'             => 'admin@tienda.com',
            'password'          => 'Admin1234',
            'id_rol'            => 1,
            'id_estado_usuario' => 1,
        ]);

        User::create([
            'name'              => 'cliente',
            'name_complete'     => 'Cliente de Prueba',
            'direccion'         => 'Calle Falsa 123',
            'telefono'          => '1155550000',
            'email'             => 'cliente@tienda.com',
            'password'          => 'Cliente1234',
            'id_rol'            => 2,
            'id_estado_usuario' => 1,
        ]);
    }
}
