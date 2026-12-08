<?php

namespace Database\Seeders;

use App\Models\Imagen;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ImagenSeeder extends Seeder
{
    public function run(): void
    {
        $productos = Producto::with('categoria')->get();
        $variantes = ['v1', 'v2', 'v3'];

        foreach ($productos as $producto) {
            $nombreCat = optional($producto->categoria)->nombre_categoria ?? 'general';
            $carpetaCat = Str::slug($nombreCat);

            foreach ($variantes as $variante) {
                $url = "storage/imagenes/productos/{$carpetaCat}/producto-{$producto->id_producto}-{$variante}.jpg";

                Imagen::updateOrCreate(
                    [
                        'producto_id' => $producto->id_producto,
                        'url' => $url,
                    ],
                    [
                        'producto_id' => $producto->id_producto,
                        'url' => $url,
                    ]
                );
            }
        }
    }
}