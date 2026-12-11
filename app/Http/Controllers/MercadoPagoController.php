<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;
use MercadoPago\MercadoPagoConfig;

class MercadoPagoController extends Controller
{
    /**
     * Productos del carrito de compras. Se leen de la sesión (CarritoController) y se completan
     * con los datos reales de la base de datos: el precio NUNCA se toma del navegador.
     * Cada ítem usa las claves que espera procesarPago(): id, nombre, cantidad y precio.
     */
    public function obtenerCarrito(): array
    {
        $carrito = session('carrito', []); // [ id_producto => cantidad ]

        $productos = Producto::whereIn('id_producto', array_keys($carrito))->get();

        $items = [];
        foreach ($productos as $producto) {
            // Solo productos activos y con stock
            if ($producto->id_estado_producto != 1 || $producto->stock < 1) {
                continue;
            }

            $items[] = [
                'id' => $producto->id_producto,
                'nombre' => $producto->nombre_producto,
                'cantidad' => min($carrito[$producto->id_producto], $producto->stock),
                'precio' => $producto->precio,
            ];
        }

        return $items;
    }

    public function procesarPago(Request $request)
    {
        //
        $accessToken = config(
            'services.mercadopago.access_token'
        );
        if (empty($accessToken)) {
            return back()->with(
                'error', 'Access token no configurado'
            );
        }
        // /2. Configuramos las credeciales de SDK
        MercadoPagoConfig::setAccessToken($accessToken);
        // /3. Instanciamos el cliente para preferencias
        $client = new PreferenceClient;
        // /4. obtenemos el carrito
        $productos = $this->obtenerCarrito();
        // /5.
        $items = [];
        foreach ($productos as $producto) {
            $items[] = [
                'id' => (string) $producto['id'],
                'title' => $producto['nombre'],
                'quantity' => $producto['cantidad'],
                'unit_price' => (float) $producto['precio'],
                'currency_id' => 'ARS',
            ];
        }

        // /6. identificador unico de la operacion
        $referencia = (string) Str::uuid();

        try {
            // 7. Creamos la preferencia de pago
            $preferencia = $client->create([
                'items' => $items,
                'external_reference' => $referencia,
                'back_urls' => [
                    'success' => route('pago.exito'),
                    'failure' => route('pago.error'),
                    'pending' => route('pago.pendiente'),
                ],
            ]);
            // 8. verificamos que MP haya devuelto una url para iniciar el pago
            if (empty($preferencia->init_point))  {
                throw new \RuntimeException('No se pudo generar la preferencia de pago');
            }

            return redirect()->away(
            $preferencia->init_point
            );
            
        } catch (MPApiException $e) {

            Log::error('MercadoPago rechazo la preferencia de pago', [
                'estado' => $e->getStatusCode(),
                'respuesta' => $e->getApiResponse()->getContent(),
            ]);

            return back()->with(
                'error', 'No se pudo iniciar el pago. Intenta nuevamente más tarde.'
            );

        } catch (\Throwable $e) {
            Log::error('Error inesperado al crear el pago', [
                'mensaje' => $e->getMessage(),
            ]);

            return back()->with(
                'error', 'No se pudo iniciar el pago. Intenta nuevamente más tarde.'
            );
        }

    }

    public function resultado(string $estado)
    {
        // estaos permitidos: success, failure, pending
        if (! in_array($estado, ['success', 'failure', 'pending'], true)) 
        {
            abort(404);
        }

        return view('frontend.pago-resultado', compact('estado'));
    }
}