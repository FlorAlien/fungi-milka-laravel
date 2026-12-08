<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Producto;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider

{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
    {
        
Paginator::useBootstrapFive();

   View::composer('layout.template', function ($view) {
        $carrito = session('carrito', []);
        $items = collect();

        if (! empty($carrito)) {
            $productos = Producto::with('imagenes')
                ->whereIn('id_producto', array_keys($carrito))
                ->get()
                ->keyBy('id_producto');

            foreach ($carrito as $id => $cantidad) {
                $producto = $productos->get($id);

                // Solo se muestran los productos que siguen disponibles
                if (! $producto || $producto->id_estado_producto != 1 || $producto->stock < 1) {
                    continue;
                }

                $cantidad = min($cantidad, $producto->stock);

                $items->push([
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'subtotal' => $producto->precio * $cantidad,
                ]);
            }
        }

        $view->with([
            'itemsCarrito'    => $items,
            'totalCarrito'    => $items->sum('subtotal'),
            'cantidadCarrito' => $items->sum('cantidad'),
        ]);
    });
}

}
