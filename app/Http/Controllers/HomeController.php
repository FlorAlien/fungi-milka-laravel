<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
    {
        // Productos marcados como destacados que ademas esten activos
        // se traen las imagenes y la categoría en la misma consulta, asi no se hace una consulta por producto.
        //se ordenan los resultados de mayor a menor
        //y se limita la cantidad de registros
        $destacados = Producto::with(['imagenes', 'categoria'])
            ->where('id_estado_producto', 1)
            ->where('destacado', 'si')
            ->latest('id_producto')
            ->take(8)
            ->get();

    // Categorias activas (1) que tengan al menos un producto cargado (hasta 5 para home)
        $categorias = Categoria::where('id_estado_categoria', 1)
            ->has('productos')
            ->with('productos.imagenes')
            ->take(5)
            ->get();

        return view('frontend.home', compact('destacados', 'categorias'));
    }
}