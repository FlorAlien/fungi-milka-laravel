<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Pedido::with(['usuario', 'estado', 'productos']);

        // Filtro por estado del pedido 
        if ($request->filled('estados')) {
            // Aseguramos que sea un array para poder recorrerlo con foreach
            $estados = (array) $request->estados;

            // Filtramos buscando en la tabla relacionada 'estado' por su columna 'nombre_estado'
            $query->whereHas('estado', function ($q) use ($estados) {
                // Agrupamos los OR entre paréntesis en SQL para que no choquen con los filtros de monto
                $q->where(function ($sub) use ($estados) {
                    foreach ($estados as $estado) {
                        if ($estado === 'preparacion') {
                            // Usamos '%preparaci%' sin tilde para evitar diferencias de acentuación en la BD
                            $sub->orWhere('nombre_estado', 'like', '%preparaci%');
                        } elseif ($estado === 'entregado') {
                            $sub->orWhere('nombre_estado', 'like', '%entregado%');
                        }
                    }
                });
            });
        }

        if ($request->filled('monto_min')) {
            $query->where('precio_total', '>=', $request->monto_min);
        }

        if ($request->filled('monto_max')) {
            $query->where('precio_total', '<=', $request->monto_max);
        }

        $pedidos = $query->orderByDesc('fecha_pedido')
            ->orderByDesc('id_pedido')
            ->get();

        return view('admin.controlDePedidos.index', compact('pedidos'));
    }

    public function show($id)
    {
        $pedido = Pedido::with([
            'usuario',
            'estado',
            'productos.imagenes',
            'productos.categoria'
        ])->find($id);

        $producto = $pedido->productos;
        $usuario = $pedido->usuario;

        return view('admin.controlDePedidos.show', compact('pedido', 'producto', 'usuario'));
    }

    public function update(Request $request, $id)
    {
        $pedido = Pedido::find($id);

        $request->validate([
            'id_estado_pedido' => 'required|integer|in:1,2'
        ]);

        $pedido->update([
            'id_estado_pedido' => $request->id_estado_pedido
        ]);

        return redirect()->back()->with('success', 'El estado del pedido #' . $pedido->id_pedido . ' fue actualizado.');
    }
}