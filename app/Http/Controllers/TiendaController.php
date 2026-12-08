<?php

namespace App\Http\Controllers;
use Illuminate\Pagination\Paginator;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Imagen;
use App\Models\Categoria;
class TiendaController extends Controller
{
    //
public function index(Request $request)
    {
        $query = Producto::with('categoria', 'imagenes')
            ->where('id_estado_producto', 1);

        // Filtro por categorías seleccionadas
        //filled() = verifica si el campo tiene algún valor (no está vacío)
        if ($request->filled('categorias')) {
            $query->whereIn('id_categoria', $request->categorias);
        }

        // Filtro por edición (normal / limitada)
        if ($request->filled('edicion')) {
            $query->whereIn('edicion', $request->edicion);
        }

        // Filtro por rango de precios
        if ($request->filled('precio_min')) {
            $query->where('precio', '>=', $request->precio_min);
        }

        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', $request->precio_max);
        }

        $productos = $query->orderByDesc('destacado')->get();

        // Categorías activas con el conteo de sus productos activos
      $categorias = Categoria::where('id_estado_categoria', 1)
      ->withCount('productos')
      ->get();

        return view('frontend.tienda', compact('productos', 'categorias'));
    }
    
    public function detalle(Producto $producto)
    {
        // Un producto pausado no se muestra al público
       if ($producto->id_estado_producto != 1) {
        return redirect()->route('frontend.tienda')->with('error', 'Este producto no está disponible.');
    }
    
        $producto->load('imagenes');
    
        return view('frontend.detalle-producto', compact('producto'));
    }

}
