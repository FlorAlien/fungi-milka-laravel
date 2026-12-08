<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Imagen;
class CarritoController extends Controller
{



    /**
     * Controlador para manejar el carrito de compras
     */
    public function index()
    {
        $carrito = session('carrito', []);
//se extran los losproductos de la collection de carrito se los llama y keyby reordena 
// las claves de esa colección para que la clave de cada objeto sea su propio id_producto asi no se recorre toda l alista 
// de nuevo
        $productos = Producto::with('imagenes')
            ->whereIn('id_producto', array_keys($carrito))
            ->get()
            ->keyBy('id_producto');
//permite ir agregando ítems y calcular el total al final en una sola línea   
        $items = collect();
        $ajustado = false;

        foreach ($carrito as $id => $cantidad) {
            $producto = $productos->get($id);
//si no existe producto u otra cirscunstancia unset lo elimina del carrito para que no quede ahí colgado
            if (! $producto || $producto->id_estado_producto != 1 || $producto->stock < 1) {
                unset($carrito[$id]);
                $ajustado = true;
                continue;
            }

            if ($cantidad > $producto->stock) {
                $cantidad = $producto->stock;
                $carrito[$id] = $cantidad;
                $ajustado = true;
            }

            $items->push([
                'producto' => $producto,
                'cantidad' => $cantidad,
                'subtotal' => $producto->precio * $cantidad,
            ]);
        }

        if ($ajustado) {
            session(['carrito' => $carrito]);
// now() = mensaje que se ve solo en esta respuesta (no en la siguiente)
            session()->now('error', 'Actualizamos tu carrito: algunos productos ya no están disponibles o cambió su stock.');
        }
//sum() = suma de todos los subtotales de los items del carrito
        $total = $items->sum('subtotal');

        return view('frontend.carrito', compact('items', 'total'));
    }

    /**
     * Agregar producto al carrito usando las nuevas columnas
     */
    /**
     * Agregar un producto. Recibe id_producto (y opcionalmente cantidad) por POST.
     * Si el producto ya estaba en el carrito, suma la cantidad.
     */
    public function agregar(Request $request)
    {
        $request->validate([
            'id_producto' => ['required', 'integer', 'exists:productos,id_producto'],
            'cantidad'    => ['nullable', 'integer', 'min:1', 'max:99'],
        ], [
            'id_producto.exists' => 'El producto que intentas agregar no existe.',
            'cantidad.integer'   => 'La cantidad debe ser un número entero.',
            'cantidad.min'       => 'La cantidad mínima es 1.',
            'cantidad.max'       => 'La cantidad máxima por vez es 99.',
        ]);

        $producto = Producto::find($request->id_producto);

        if ($producto->id_estado_producto != 1 || $producto->stock < 1) {
            return redirect()->back()->with('error', "'{$producto->nombre_producto}' no está disponible por el momento.");
        }
//desde el detalle de producto si viene con número elegido toma ese valor, filled es true si el campo 
// existe y no está vacío, sino toma 1 por defecto (en tienda)
        $cantidad = $request->filled('cantidad') ? (int) $request->cantidad : 1;

        $carrito = session('carrito', []);
        $nuevaCantidad = ($carrito[$producto->id_producto] ?? 0) + $cantidad;

        if ($nuevaCantidad > $producto->stock) {
            return redirect()->back()->with('error', "Solo quedan {$producto->stock} unidades de '{$producto->nombre_producto}'.");
        }

        $carrito[$producto->id_producto] = $nuevaCantidad;
        session(['carrito' => $carrito]);

        return redirect()->back()->with('success', "Agregaste '{$producto->nombre_producto}' al carrito.");
    }

    /**
     * Cambiar la cantidad de un producto que ya está en el carrito.
     * Producto $producto: Laravel lo busca por el id de la URL (route model binding).
     */
    public function actualizar(Request $request, Producto $producto)
    {
        $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'cantidad.required' => 'Indica la cantidad.',
            'cantidad.integer'  => 'La cantidad debe ser un número entero.',
            'cantidad.min'      => 'La cantidad mínima es 1.',
            'cantidad.max'      => 'La cantidad máxima es 99.',
        ]);

        $carrito = session('carrito', []);
//verifica si una clave existe dentro de un array y su valor no es null
        if (! isset($carrito[$producto->id_producto])) {
            return redirect()->route('carrito.index')->with('error', 'Ese producto no está en tu carrito.');
        }

        if ($request->cantidad > $producto->stock) {
            return redirect()->route('carrito.index')
                ->with('error', "Solo quedan {$producto->stock} unidades de '{$producto->nombre_producto}'.");
        }

        $carrito[$producto->id_producto] = (int) $request->cantidad;
        session(['carrito' => $carrito]);

        return redirect()->route('carrito.index')->with('success', 'Cantidad actualizada.');
    }


    /**
     * Sacar un producto del carrito.
     */
    public function eliminar(Producto $producto)
    {
        $carrito = session('carrito', []);
        unset($carrito[$producto->id_producto]);
        session(['carrito' => $carrito]);

        return redirect()->route('carrito.index')->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Vaciar todo el carrito.
     */
    public function vaciar()
    {
        session()->forget('carrito');

        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado correctamente.');
    }



}
