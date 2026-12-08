<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;

class AdminPerfilController extends Controller
{
public function index()
{
    $admin = Auth::user()->load('rol');

    // Ajustá los textos ('Pendiente', 'En preparación') o usá id_estado_pedido según tu tabla de estados
    $pedidosPendientes = Pedido::whereHas('estado', function ($q) {
        $q->where('nombre_estado', 'Pendiente');
    })->count();

    $pedidosEnPreparacion = Pedido::whereHas('estado', function ($q) {
        $q->where('nombre_estado', 'En preparación');
    })->count();

    $totalPedidos = Pedido::count();

    return view('admin.perfil', compact(
        'admin',
        'pedidosPendientes',
        'pedidosEnPreparacion',
        'totalPedidos'
    ));
}

    public function edit()
    {
        $admin = Auth::user();

        if (!$admin) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión primero.');
        }

        return view('admin.editPerfil', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::user();

        if (!$admin) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión primero.');
        }


        $request->validate([
            'name_complete' => 'required|string|max:50',
            'telefono' => 'required|numeric|digits:10',
            'email' => 'required|email|unique:users,email,' . $admin->id, // Evita error de duplicado 
            'direccion' => 'required|string|max:100',
            'name' => 'required|alpha_num|min:3|max:30|unique:users,name,' . $admin->id,
        ],
        [
            'name_complete.required' => 'El nombre completo es obligatorio.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.numeric' => 'El teléfono debe contener solo números.',
            'telefono.digits' => 'El teléfono debe tener exactamente 10 dígitos.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'direccion.required' => 'La dirección es obligatoria.',
            'name.required' => 'El nombre de usuario es obligatorio.',
            'name.alpha_num' => 'El nombre de usuario solo puede contener letras y números.',
            'name.min' => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'name.max' => 'El nombre de usuario no puede tener más de 30 caracteres.',
            'name.unique' => 'Este nombre de usuario ya está en uso.',
        ]);

    
        $admin->name_complete = $request->name_complete;
        $admin->direccion = $request->direccion;
        $admin->telefono = $request->telefono;
        $admin->email = $request->email;
        $admin->name = $request->name;

        // Cpntrolamos si el guardado falla 
        try {
            $admin->save();
            return redirect()->route('admin.perfil')->with('success', 'Perfil administrativo actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput() // mantiene lo q el admin escribip en el formulario
                ->withErrors(['usuario' => 'Error al actualizar el perfil de administrador. Por favor, inténtalo de nuevo.']);
        }
    }
}
