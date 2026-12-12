<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\MercadoPagoConfig;

class PedidoController extends Controller
{
    /**
     * Finalizar la compra: convierte el carrito (sesión) en un pedido real en la base de datos.
     * Ya no es una ruta: la llama confirmarPago() una vez que el pago fue verificado.
     * $idPago = id del pago de Mercado Pago con el que se paga este pedido.
     */
    public function finalizar(?string $idPago = null)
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
            $pedido = DB::transaction(function () use ($carrito, $idPago) {

             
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

                // Crear el pedido (estado 1 = en preparación) y dejar registrado con qué pago se hizo
                $pedido = Pedido::create([
                    'id_usuario'       => Auth::id(),
                    'fecha_pedido'     => now(),
                    'precio_total'     => $total,
                    'id_estado_pedido' => 1,
                    'id_pago'          => $idPago,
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
        } catch (UniqueConstraintViolationException $e) {
            // Dos peticiones con el MISMO pago llegaron a la vez: la columna unique de id_pago frenó a la segunda
            // y la transacción deshizo todo lo que había hecho (el stock no se descuenta dos veces).
            return redirect()->route('perfil.index')->with('error', 'Ese pago ya fue utilizado en un pedido.');
        }

        session()->forget('carrito');

        //  redirigimos a una página GET para que, si el cliente recarga,
        // no se vuelva a enviar el formulario (y no se cree el pedido dos veces).
        return redirect()->route('pedidos.exito', $pedido);
    }

    /**
     * Mercado Pago vuelve a esta URL (back_urls.success) cuando el pago se aprobó, y agrega a la URL
     * datos como ?status=approved&payment_id=123. El pedido se crea recién ACÁ, no antes de pagar.
     */
    public function confirmarPago(Request $request)
    {

        // Si el carrito ya está vacío, el pedido ya se registró (por ejemplo, el cliente recargó la página)
        if (empty(session('carrito', []))) {
            return redirect()->route('perfil.index')->with('success', 'Tu pedido ya fue registrado. Podés verlo en tu perfil.');
        }
        // 1) La URL tiene que traer el estado "approved" y el id del pago
        if ($request->query('status') !== 'approved' || ! $request->filled('payment_id')) {
            return redirect()->route('pago.error');
        }

        // 2) Cualquiera puede escribir esa URL a mano, así que NO alcanza con confiar en ella:
        //    se consulta el pago directamente a la API de Mercado Pago.
        try {
            MercadoPagoConfig::setAccessToken(config('services.mercadopago.access_token'));
            $pago = (new PaymentClient)->get((int) $request->query('payment_id'));
        } catch (\Throwable $e) {
            Log::error('No se pudo verificar el pago en Mercado Pago', ['mensaje' => $e->getMessage()]);

            return redirect()->route('pago.error');
        }

        if ($pago->status !== 'approved') {
            return redirect()->route('pago.pendiente');
        }

        // 3) Un pago solo puede usarse UNA vez: si ya hay un pedido con este id_pago, se rechaza
        if (Pedido::where('id_pago', (string) $pago->id)->exists()) {
            return redirect()->route('perfil.index')->with('error', 'Ese pago ya fue utilizado en un pedido.');
        }

        // 4) El monto pagado tiene que coincidir con el total actual del carrito (calculado con precios de la base)
        $carrito = session('carrito', []);
        $total = Producto::whereIn('id_producto', array_keys($carrito))
            ->get()
            ->sum(fn ($producto) => $producto->precio * $carrito[$producto->id_producto]);

        if (abs((float) $pago->transaction_amount - (float) $total) > 0.01) {
            Log::warning('El monto pagado no coincide con el carrito', ['pago' => $pago->transaction_amount, 'carrito' => $total]);

            return redirect()->route('pago.error');
        }

        // 5) Todo OK: se reutiliza la lógica de siempre (crea el pedido, descuenta stock y vacía el carrito)
        return $this->finalizar((string) $pago->id);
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

        return view('frontend.pago-resultado', ['estado' => 'success', 'pedido' => $pedido]);
    }
}