<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with('categoria', 'imagenes');

        if ($request->filled('edicion')) {
            $query->whereIn('edicion', $request->edicion);
        }

        if ($request->filled('categorias')) {
            $query->whereIn('id_categoria', $request->categorias);
        }

        if ($request->filled('estados')) {
            $query->whereIn('id_estado_producto', $request->estados);
        }

        if ($request->filled('precio_min')) {
            $query->where('precio', '>=', $request->precio_min);
        }

        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', $request->precio_max);
        }

        $productos = $query->orderBy('id_producto')->get();
        $categorias = Categoria::all();

        $totalProductos = Producto::count();
        $productosActivos = Producto::where('id_estado_producto', 1)->count();
        $productosInactivos = Producto::where('id_estado_producto', '!=', 1)->count();

        return view('admin.productos.index', compact(
            'productos',
            'categorias',
            'totalProductos',
            'productosActivos',
            'productosInactivos'
        ));
    }

    public function create()
    {
        $categorias = Categoria::where('id_estado_categoria', 1)->get();
        return view('admin.productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_producto'   => 'required|string|max:100',
            'descripcion_texto' => 'required|string',
            'edicion'           => 'required|string|in:normal,limitada',
            'stock'             => 'required|integer|min:0',
            'precio'            => 'required|numeric|min:0',
            'id_categoria'      => 'required|exists:categoria_productos,id_categoria',
            'imagenes'          => 'required|array|size:3',
            'imagenes.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nombre_producto.required'   => 'El nombre del producto es obligatorio.',
            'descripcion_texto.required' => 'La descripción es obligatoria.',
            'edicion.required'           => 'Debe seleccionar una edición.',
            'edicion.in'                 => 'La edición seleccionada no es válida.',
            'stock.required'             => 'La cantidad en stock es obligatoria.',
            'stock.integer'              => 'El stock debe ser un número entero.',
            'stock.min'                  => 'El stock no puede ser negativo.',
            'precio.required'            => 'El precio es obligatorio.',
            'precio.numeric'             => 'El precio debe ser un número válido.',
            'precio.min'                 => 'El precio no puede ser negativo.',
            'id_categoria.required'      => 'Debe seleccionar una categoría.',
            'id_categoria.exists'        => 'La categoría seleccionada no es válida.',
            'imagenes.required'          => 'Las imágenes son obligatorias.',
            'imagenes.size'              => 'Debes subir exactamente 3 imágenes.',
            'imagenes.*.image'           => 'Cada archivo seleccionado debe ser una imagen válida.',
            'imagenes.*.mimes'           => 'Las imágenes deben ser de tipo: jpeg, png, jpg o webp.',
            'imagenes.*.max'             => 'Cada imagen no puede superar los 2 MB.',
        ]);

        // Buscamos la categoría elegida y convertimos su nombre en un formato seguro para carpeta (ej: "mente-y-enfoque")
        $categoria = Categoria::where('id_categoria', $validated['id_categoria'])->first();
        $carpetaCategoria = Str::slug($categoria->nombre_categoria);

        $producto = Producto::create([
            'nombre_producto'    => $validated['nombre_producto'],
            'descripcion_texto'  => $validated['descripcion_texto'],
            'precio'             => $validated['precio'],
            'stock'              => $validated['stock'],
            'id_categoria'       => $validated['id_categoria'],
            'edicion'            => $validated['edicion'],
            'id_estado_producto' => 2, // Se crea pausado por defecto hasta activarlo
        ]);

        // Guardado de las 3 imágenes del producto
        if ($request->hasFile('imagenes')) {
            // Ruta relativa dentro de storage/app/public/
            $directorioDestino = 'imagenes/productos/' . $carpetaCategoria;

            // Recorremos los 3 archivos subidos ($index vale 0, 1 y 2)
            foreach ($request->file('imagenes') as $index => $file) {
                $numeroVista = $index + 1; // Vista 1, 2 o 3
                $extension = strtolower($file->getClientOriginalExtension()); // Ej: jpg, png, webp

                // Armamos un nombre ordenado y único por producto y vista (ej: producto5v1.jpg)
                $filename = "producto{$producto->id_producto}v{$numeroVista}.{$extension}";

                // Guardamos el archivo físico en el disco 'public' (storage/app/public/imagenes/productos/...)
                $file->storeAs($directorioDestino, $filename, 'public');

                // Registramos la ruta pública en la tabla 'imagenes' asociada a este producto
                $producto->imagenes()->create([
                    'url' => 'storage/' . $directorioDestino . '/' . $filename,
                ]);
            }
        }

        return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente.');
    }

    public function show(Producto $producto)
    {
        $producto->load('imagenes');
        return view('admin.productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('id_estado_categoria', 1)->get();
        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre_producto'      => 'required|string|max:100',
            'descripcion_texto'    => 'required|string',
            'edicion'              => 'required|string|in:normal,limitada',
            'stock'                => 'required|integer|min:0',
            'precio'               => 'required|numeric|min:0',
            'id_categoria'         => 'required|exists:categoria_productos,id_categoria',
            'imagenes'             => 'nullable|array|size:3',
            'imagenes.*'           => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nombre_producto.required'   => 'El nombre del producto es obligatorio.',
            'descripcion_texto.required' => 'La descripción es obligatoria.',
            'edicion.required'           => 'Debe seleccionar una edición.',
            'stock.required'             => 'La cantidad en stock es obligatoria.',
            'precio.required'            => 'El precio es obligatorio.',
            'id_categoria.required'      => 'Debe seleccionar una categoría.',
            'id_categoria.exists'        => 'La categoría seleccionada no es válida.',
            'imagenes.size'              => 'Si deseás reemplazar las imágenes, debés subir exactamente 3.',
            'imagenes.*.image'           => 'Cada archivo seleccionado debe ser una imagen válida.',
            'imagenes.*.mimes'           => 'Las imágenes deben ser de tipo: jpeg, png, jpg o webp.',
            'imagenes.*.max'             => 'Cada imagen no puede superar los 2 MB.',
        ]);

        $categoria = Categoria::where('id_categoria', $validated['id_categoria'])->first();
        $carpetaCategoria = Str::slug($categoria->nombre_categoria);

        $nuevoEstado = $producto->id_estado_producto;
        if ((int) $validated['stock'] === 0) {
            $nuevoEstado = 2;
        } elseif ((int) $validated['stock'] > 0 && $producto->id_estado_producto == 2) {
            $nuevoEstado = 1;
        }

        $producto->update([
            'nombre_producto'      => $validated['nombre_producto'],
            'descripcion_texto'    => $validated['descripcion_texto'],
            'precio'               => $validated['precio'],
            'stock'                => $validated['stock'],
            'id_categoria'         => $validated['id_categoria'],
            'edicion'              => $validated['edicion'],
            'id_estado_producto'   => $nuevoEstado,
        ]);

        // Si el admin subió 3 imágenes nuevas, borramos las anteriores del disco y de la BD y guardamos las nuevas
        if ($request->hasFile('imagenes')) {
            foreach ($producto->imagenes as $imagenVieja) {
                $rutaRelativa = ltrim(str_replace('storage/', '', $imagenVieja->url), '/');
                Storage::disk('public')->delete($rutaRelativa);
            }
            $producto->imagenes()->delete();

            $directorioDestino = 'imagenes/productos/' . $carpetaCategoria;
            $marcaTiempo = time();

            foreach ($request->file('imagenes') as $index => $file) {
                $numeroVista = $index + 1;
                $extension = strtolower($file->getClientOriginalExtension());
                $filename = "producto{$producto->id_producto}v{$numeroVista}_{$marcaTiempo}.{$extension}";

                $file->storeAs($directorioDestino, $filename, 'public');

                $producto->imagenes()->create([
                    'url' => 'storage/' . $directorioDestino . '/' . $filename,
                ]);
            }
        }

        return redirect()->route('productos.index')->with('success', 'Producto actualizado de forma exitosa.');
    }

    public function cambiarEstado(Request $request, $id)
    {
        $producto = Producto::where('id_producto', $id)->first();

        $request->validate([
            'nuevo_estado' => 'required|in:1,2',
        ]);

        if ($request->nuevo_estado == 1 && $producto->stock <= 0) {
            return redirect()->back()->with('error', "No se puede activar el producto {$producto->nombre_producto} porque su stock actual es 0. Primero añade stock.");
        }

        $producto->update([
            'id_estado_producto' => $request->nuevo_estado,
        ]);

        return redirect()->back()->with('success', 'El estado del producto fue actualizado.');
    }

    public function cambiarDestacado(Request $request, $id)
    {
        $producto = Producto::where('id_producto', $id)->first();

        $request->validate([
            'destacado' => 'required|in:si,no',
        ]);

        $producto->update([
            'destacado' => $request->destacado,
        ]);

        return redirect()->back()->with('success', 'Destacado actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        // Verificamos si el producto figura en algún pedido registrado en la tabla intermedia
        $tienePedidos = DB::table('detalle_pedido')
            ->where('id_producto', $producto->id_producto)
            ->exists();

        if ($tienePedidos) {
            return redirect()->back()->with(
                'error',
                "No se puede eliminar '{$producto->nombre_producto}' porque forma parte de pedidos registrados. Podés pausarlo en su lugar."
            );
        }

        foreach ($producto->imagenes as $imagen) {
            $rutaRelativa = ltrim(str_replace('storage/', '', $imagen->url), '/');
            Storage::disk('public')->delete($rutaRelativa);
        }

        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente.');
    }
}