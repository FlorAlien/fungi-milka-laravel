<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')->latest('id_categoria')->get();
        return view('admin.controlDeCategorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.controlDeCategorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_categoria'    => 'required|string|max:100|unique:categoria_productos,nombre_categoria',
            'id_estado_categoria' => 'nullable|in:1,2',
        ], [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.max'      => 'El nombre no puede superar los 100 caracteres.',
            'nombre_categoria.unique'   => 'Esta categoría ya existe.',
        ]);

        Categoria::create([
            'nombre_categoria'    => $request->nombre_categoria,
            'id_estado_categoria' => $request->input('id_estado_categoria', 2),
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoría creada con éxito.');
    }

    public function show(Categoria $categoria)
    {
        return view('admin.controlDeCategorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.controlDeCategorias.edit', compact('categoria'));
    }

    public function update(Request $request, string $id)
    {
        $categoria = Categoria::where('id_categoria', $id)->first();

        // Cambio rápido de estado (si no se envió el campo nombre_categoria)
        if (!$request->has('nombre_categoria') && $request->has('id_estado_categoria')) {
            $request->validate([
                'id_estado_categoria' => 'required|in:1,2',
            ]);

            $categoria->update([
                'id_estado_categoria' => $request->id_estado_categoria,
            ]);

            $statusText = ($request->id_estado_categoria == 1) ? 'Activa' : 'Pausada';
            return redirect()->back()->with('success', 'El estado se actualizó a: ' . $statusText);
        }

        // Edición completa desde edit.blade.php
        $request->validate([
            'nombre_categoria'    => 'required|string|max:100|unique:categoria_productos,nombre_categoria,' . $categoria->id_categoria . ',id_categoria',
            'id_estado_categoria' => 'required|in:1,2',
        ], [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.max'      => 'El nombre no puede superar los 100 caracteres.',
            'nombre_categoria.unique'   => 'Ya existe otra categoría con ese nombre.',
            'id_estado_categoria.required' => 'Debe seleccionar un estado.',
        ]);

        $categoria->update([
            'nombre_categoria'    => $request->nombre_categoria,
            'id_estado_categoria' => $request->id_estado_categoria,
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoría actualizada con éxito.');
    }

    public function destroy(string $id)
    {
        $categoria = Categoria::where('id_categoria', $id)->first();

        if ($categoria->productos()->count() > 0) {
            return redirect()->back()->with(
                'error',
                "No podés eliminar la categoría '{$categoria->nombre_categoria}' porque tiene productos asociados."
            );
        }

        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoría eliminada correctamente.');
    }
}