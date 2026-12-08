<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // count() y sum() le piden el resultado directamente a la base de datos
      
        $pedidosNuevos    = Pedido::where('id_estado_pedido', 1)->count();   // 1 = en preparación
        $ventasTotales    = Pedido::sum('precio_total');
        $productosActivos = Producto::where('id_estado_producto', 1)->count();

        //  usuarios cuyo rol se llama 'cliente' (whereHas filtra por la relación rol())
        $totalClientes = User::whereHas('rol', fn ($consulta) => $consulta->where('nombre_rol', 'cliente'))->count();

        
        $ultimosPedidos = Pedido::with(['usuario', 'estado'])
            ->latest('id_pedido')
            ->take(5)
            ->get();

        // Productos activos con poco stock (5 o menos), los más urgentes primero
        $pocoStock = Producto::where('id_estado_producto', 1)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'pedidosNuevos',
            'ventasTotales',
            'productosActivos',
            'totalClientes',
            'ultimosPedidos',
            'pocoStock'
        ));
    }
}