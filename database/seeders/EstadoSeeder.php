<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadoSeeder extends Seeder
{
    /**
     * Tablas maestras de estados. Los ids coinciden con lo que ya usa el código:
     * usuario 2 = suspendido (AuthController), producto/categoría 2 = pausado,
     * pedido 1 = en preparación.
     */
    public function run(): void
    {
        DB::table('estado_usuario')->insert([
            ['id_estado_usuario' => 1, 'nombre_estado_usuario' => 'Activo'],
            ['id_estado_usuario' => 2, 'nombre_estado_usuario' => 'Suspendido'],
        ]);

    }
}
