<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * Finalizar la compra: convierte el carrito (sesión) en un pedido real en la base de datos.
     * Se ejecuta como POST y solo lo puede usar un cliente logueado (lo garantizan los middlewares de la ruta).
     */
    public function finalizar()
    {
        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('frontend.tienda')->with('error', 'Tu carrito está vacío.');
        }

        try {
            /*
             * DB::transaction = "todo o nada": si algo falla (o lanzamos una excepción) adentro del bloque,
             * la base de datos deshace TODO lo que se hizo. Así nunca queda un pedido a medias
             * (por ejemplo un pedido creado pero con el stock sin descontar).
             */
            $pedido = DB::transaction(function () use ($carrito) {

             
                $productos = Producto::whereIn('id_producto', array_keys($carrito))
                    ->get()
                    ->keyBy('id_producto');

                // Validar TODO antes de escribir nada y calcular el total con los precios actuales de la base.
                $total = 0;

                foreach ($carrito as $id => $cantidad) {
                    $producto = $productos->get($id);

                    if (! $producto || $producto->id_estado_producto != 1) {
                        throw new \DomainException('Uno de los productos de tu carrito ya no está disponible.');
                    }

                    if ($producto->stock < $cantidad) {
                        throw new \DomainException("No hay stock suficiente de '{$producto->nombre_producto}' (quedan {$producto->stock}).");
                    }

                    $total += $producto->precio * $cantidad;
                }

                // Crear el pedido (estado 1 = en preparación)
                $pedido = Pedido::create([
                    'id_usuario'       => Auth::id(),
                    'fecha_pedido'     => now(),
                    'precio_total'     => $total,
                    'id_estado_pedido' => 1,
                ]);

                // Guardar el detalle y descontar el stock
                foreach ($carrito as $id => $cantidad) {
                    $producto = $productos->get($id);

                    // attach() inserta una fila en la tabla intermedia detalle_pedido (relación muchos a muchos).
                    // Se guarda el precio del momento: si mañana cambia, este pedido conserva lo que se pagó.
                    //Es el metodo de Eloquent para relaciones muchos a muchos
                    $pedido->productos()->attach($id, [
                        'cantidadComprada' => $cantidad,
                        'precio_unitario'  => $producto->precio,
                    ]);

                    $producto->stock -= $cantidad;

                    // Sin stock el producto se pausa solo
                    if ($producto->stock <= 0) {
                        $producto->stock = 0;
                        $producto->id_estado_producto = 2;
                    }

                    $producto->save();
                }

                return $pedido;
            });
        } catch (\DomainException $e) {
            // Solo atrapamos NUESTROS errores de negocio (stock, producto no disponible).
            // Un error inesperado (por ejemplo de la base de datos) no se oculta: queda registrado en el log.
            return redirect()->route('carrito.index')->with('error', $e->getMessage());
        }

        session()->forget('carrito');

        //  redirigimos a una página GET para que, si el cliente recarga,
        // no se vuelva a enviar el formulario (y no se cree el pedido dos veces).
        return redirect()->route('pedidos.exito', $pedido);
    }

    /**
     * Página de "compra exitosa". Un cliente solo puede ver SUS pedidos (si no, 403).
     */
    public function exito(Pedido $pedido)
    {
        if ((int) $pedido->id_usuario !== (int) Auth::id()) {
            return redirect()->route('frontend.home')->with('error', 'No tenés permiso para ver este pedido.');
        }

        $pedido->load(['productos.imagenes', 'estado']);

        return view('frontend.aftercompraexitosa', compact('pedido'));
    }
}