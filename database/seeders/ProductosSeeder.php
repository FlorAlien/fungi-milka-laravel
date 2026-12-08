<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductosSeeder extends Seeder
{
    public function run(): void
    {
        
// 0. Estados necesarios para cumplir con las llaves foráneas
    DB::table('estado_categoria')->insertOrIgnore([
        ['id_estado_categoria' => 1, 'nombre_estado_categoria' => 'Activo'],
        ['id_estado_categoria' => 2, 'nombre_estado_categoria' => 'Pausado'],
    ]);

    DB::table('estado_producto')->insertOrIgnore([
        ['id_estado_producto' => 1, 'nombre_estado' => 'Activo'],
        ['id_estado_producto' => 2, 'nombre_estado' => 'Pausado'],
    ]);

    // 1. Categorías (insertOrIgnore evita error si lo volvés a correr)
    DB::table('categoria_productos')->insertOrIgnore([
        ['id_categoria' => 1, 'nombre_categoria' => 'Mente y Enfoque', 'id_estado_categoria' => 1],
        ['id_categoria' => 2, 'nombre_categoria' => 'Salud Digestiva', 'id_estado_categoria' => 1],
        ['id_categoria' => 3, 'nombre_categoria' => 'Cuidado de la Piel', 'id_estado_categoria' => 1],
        ['id_categoria' => 4, 'nombre_categoria' => 'Packs Mixtos 60+60', 'id_estado_categoria' => 1],
        ['id_categoria' => 5, 'nombre_categoria' => 'Botellas y Accesorios', 'id_estado_categoria' => 1],
    ]);
$now = now();
        // 2. Productos (12 en total: 9 hongos medicinales + 3 botellas)
        DB::table('productos')->insert([
            [
                'nombre_producto' => 'Melena de León - 60 Cápsulas',
                'stock' => 45,
                'precio' => 24500.00,
                'descripcion_texto' => 'Extracto puro de hongo Melena de León (Hericium erinaceus) en formato de 60 cápsulas vegetales. Ideal para potenciar la memoria, la concentración y el rendimiento cognitivo diario.',
                'edicion' => 'normal',
                'destacado' => 'si',
                'id_categoria' => 1,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Melena de León - 120 Cápsulas',
                'stock' => 30,
                'precio' => 43900.00,
                'descripcion_texto' => 'Presentación rendimiento doble de 120 cápsulas vegetales de Melena de León. Apoya la neurogénesis, la claridad mental y el enfoque sostenido durante 2 meses de toma continua.',
                'edicion' => 'normal',
                'destacado' => 'no',
                'id_categoria' => 1,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Cordyceps Enfoque y Energía - 60 Cápsulas',
                'stock' => 35,
                'precio' => 25900.00,
                'descripcion_texto' => 'Suplemento de 60 cápsulas de Cordyceps militaris. Combate la fatiga mental y física, mejora la oxigenación y brinda energía limpia sin nerviosismo ni caídas bruscas.',
                'edicion' => 'normal',
                'destacado' => 'no',
                'id_categoria' => 1,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Cola de Pavo Salud Digestiva - 60 Cápsulas',
                'stock' => 40,
                'precio' => 23800.00,
                'descripcion_texto' => 'Extracto concentrado de Cola de Pavo (Trametes versicolor) en 60 cápsulas. Rico en prebióticos naturales que fortalecen la microbiota intestinal, alivian la pesadez estomacal y refuerzan defensas.',
                'edicion' => 'normal',
                'destacado' => 'si',
                'id_categoria' => 2,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Chaga y Maitake Estómago - 120 Cápsulas',
                'stock' => 25,
                'precio' => 44500.00,
                'descripcion_texto' => 'Fórmula digestiva de 120 cápsulas con Chaga y Maitake. Contribuye a desinflamar la mucosa gástrica, equilibrar la flora intestinal y mejorar la digestión diaria.',
                'edicion' => 'normal',
                'destacado' => 'no',
                'id_categoria' => 2,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Tremella Piel Hidratada - 60 Cápsulas',
                'stock' => 38,
                'precio' => 26500.00,
                'descripcion_texto' => 'Conocido como el hongo de la belleza, Tremella fuciformis en 60 cápsulas ayuda a retener la humedad celular, aportar elasticidad y dar luminosidad natural a la piel desde adentro.',
                'edicion' => 'normal',
                'destacado' => 'si',
                'id_categoria' => 3,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Reishi Antioxidante Piel - 120 Cápsulas',
                'stock' => 20,
                'precio' => 46200.00,
                'descripcion_texto' => 'Edición especial de 120 cápsulas de Reishi (Ganoderma lucidum). Su alto poder antioxidante y adaptógeno reduce el estrés oxidativo, calma rojeces y favorece la regeneración cutánea.',
                'edicion' => 'limitada',
                'destacado' => 'no',
                'id_categoria' => 3,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Mix Mente y Calma (60 Melena + 60 Reishi)',
                'stock' => 22,
                'precio' => 45800.00,
                'descripcion_texto' => 'Combo funcional de 120 cápsulas totales (60 de Melena de León para el día + 60 de Reishi para la noche). Claridad mental durante tu jornada y descanso reparador sin estrés.',
                'edicion' => 'limitada',
                'destacado' => 'si',
                'id_categoria' => 4,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Mix Piel y Digestión (60 Tremella + 60 Cola de Pavo)',
                'stock' => 28,
                'precio' => 44900.00,
                'descripcion_texto' => 'Dúo sinérgico de 120 cápsulas totales (60 de Tremella + 60 de Cola de Pavo). Cuidado integral del eje intestino-piel para mejorar la microbiota y lucir una piel más sana e hidratada.',
                'edicion' => 'normal',
                'destacado' => 'no',
                'id_categoria' => 4,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Botella Térmica Acero Inoxidable 750ml',
                'stock' => 18,
                'precio' => 34900.00,
                'descripcion_texto' => 'Botella térmica de doble pared de acero inoxidable con cierre hermético antiderrame. Mantiene el agua fría hasta 24 horas y bebidas calientes hasta 12 horas, ideal para acompañar tus cápsulas.',
                'edicion' => 'limitada',
                'destacado' => 'si',
                'id_categoria' => 5,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Botella Hidratación Diaria 2 Litros',
                'stock' => 26,
                'precio' => 19500.00,
                'descripcion_texto' => 'Botella de gran capacidad de 2 litros con manija ergonómica, pico rebatible y marcas medidoras de consumo horario. Libre de BPA, perfecta para cumplir tu meta de hidratación diaria.',
                'edicion' => 'normal',
                'destacado' => 'no',
                'id_categoria' => 5,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_producto' => 'Botella Clásica Resistente 1 Litro',
                'stock' => 50,
                'precio' => 14800.00,
                'descripcion_texto' => 'Botella liviana de uso diario fabricada en polímero Tritán de alta resistencia a golpes y caídas. Tapa a rosca con correa sujetadora, apta para mochila, gimnasio u oficina.',
                'edicion' => 'normal',
                'destacado' => 'no',
                'id_categoria' => 5,
                'id_estado_producto' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}