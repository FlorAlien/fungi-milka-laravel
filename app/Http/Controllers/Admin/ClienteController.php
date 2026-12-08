<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('id_rol', 2);

        if ($request->filled('buscar')) {
            $termino = trim($request->buscar);
            $query->where(function ($q) use ($termino) {
                $q->where('email', 'like', "%{$termino}%")
                  ->orWhere('name', 'like', "%{$termino}%")
                  ->orWhere('name_complete', 'like', "%{$termino}%");
            });
        }

        $clientes = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.controlDeClientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.controlDeClientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'         => 'required|string|max:255',
            'apellido'       => 'required|string|max:255',
            'telefono'       => 'required|string|max:20',
            'email'          => 'required|string|email|max:255|unique:users,email',
            'calle'          => 'required|string|max:255',
            'numero'         => 'required|string|max:255',
            'nombre_usuario' => 'required|string|max:255|unique:users,name',
            'contrasena'     => ['required', 'string', Password::min(8)],
        ], [
            'nombre.required'         => 'El primer nombre es un campo requerido.',
            'apellido.required'       => 'El apellido es un campo requerido.',
            'telefono.required'       => 'El teléfono es un campo requerido.',
            'email.required'          => 'El email es un campo requerido.',
            'email.email'             => 'Por favor ingrese un email válido.',
            'email.unique'            => 'Este email ya está registrado.',
            'calle.required'          => 'El nombre de la calle es un campo requerido.',
            'numero.required'         => 'El número de la calle es un campo requerido.',
            'nombre_usuario.required' => 'El nombre de usuario es un campo requerido.',
            'nombre_usuario.unique'   => 'Este nombre de usuario ya está registrado.',
            'contrasena.required'     => 'La contraseña es un campo requerido.',
            'contrasena.min'          => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        User::create([
            'name'              => $request->nombre_usuario,
            'name_complete'     => $request->nombre . ' ' . $request->apellido,
            'direccion'         => $request->calle . ' ' . $request->numero,
            'telefono'          => $request->telefono,
            'email'             => $request->email,
            'password'          => $request->contrasena,
            'id_rol'            => 2,
            'id_estado_usuario' => 1,
        ]);

        return redirect()->route('clientes.index')->with('success', 'Cliente creado de forma exitosa por el administrador.');
    }

    public function show(User $cliente)
    {
        if ($cliente->id_rol != 2) {
            return redirect()->route('clientes.index')->with('error', 'El usuario seleccionado no es un cliente.');
        }

        $pedidos = Pedido::where('id_usuario', $cliente->id)
            ->with(['estado', 'productos'])
            ->orderByDesc('fecha_pedido')
            ->get();

        return view('admin.controlDeClientes.show', compact('cliente', 'pedidos'));
    }

    public function edit(User $cliente)
    {
        if ($cliente->id_rol != 2) {
            return redirect()->route('clientes.index')->with('error', 'El usuario seleccionado no es un cliente.');
        }

        return view('admin.controlDeClientes.edit', compact('cliente'));
    }

    public function update(Request $request, User $cliente)
    {
        if ($cliente->id_rol != 2) {
            return redirect()->route('clientes.index')->with('error', 'El usuario seleccionado no es un cliente.');
        }

        if ($request->has('accion_estado')) {
            $request->validate([
                'id_estado_usuario' => 'required|in:1,2',
            ]);

            $cliente->update([
                'id_estado_usuario' => $request->id_estado_usuario,
            ]);

            $texto = $request->id_estado_usuario == 1 ? 'activado' : 'suspendido';
            return redirect()->back()->with('success', "El usuario fue {$texto} correctamente.");
        }

        $request->validate([
            'name_complete' => 'required|string|max:50',
            'telefono'      => 'required|numeric|digits:10',
            'email'         => 'required|email|unique:users,email,' . $cliente->id,
            'direccion'     => 'required|string|max:100',
            'name'          => 'required|alpha_num|min:3|max:30|unique:users,name,' . $cliente->id,
        ], [
            'name_complete.required' => 'El nombre completo es obligatorio.',
            'telefono.required'      => 'El teléfono es obligatorio.',
            'telefono.numeric'       => 'El teléfono debe contener solo números.',
            'telefono.digits'        => 'El teléfono debe tener exactamente 10 dígitos.',
            'email.required'         => 'El correo electrónico es obligatorio.',
            'email.email'            => 'Debe ingresar un correo electrónico válido.',
            'email.unique'           => 'Este correo electrónico ya está registrado.',
            'direccion.required'     => 'La dirección es obligatoria.',
            'name.required'          => 'El nombre de usuario es obligatorio.',
            'name.alpha_num'         => 'El nombre de usuario solo puede contener letras y números.',
            'name.min'               => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'name.max'               => 'El nombre de usuario no puede tener más de 30 caracteres.',
            'name.unique'            => 'Este nombre de usuario ya está en uso.',
        ]);

        $cliente->name_complete = $request->name_complete;
        $cliente->direccion     = $request->direccion;
        $cliente->telefono      = $request->telefono;
        $cliente->email         = $request->email;
        $cliente->name          = $request->name;
        $cliente->id_rol        = 2;

        try {
            $cliente->save();
            return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['cliente' => 'Error al actualizar el cliente. Por favor, inténtalo de nuevo.']);
        }
    }

    public function destroy(User $cliente)
    {
        if ($cliente->id_rol != 2) {
            return redirect()->route('clientes.index')->with('error', 'El usuario seleccionado no es un cliente.');
        }

        if (Pedido::where('id_usuario', $cliente->id)->exists()) {
            return redirect()->back()->with('error', "No se puede eliminar a {$cliente->name} porque tiene pedidos registrados. Podés suspender su cuenta.");
        }

        try {
            $cliente->delete();
            return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'No se pudo eliminar el cliente. Intentá suspender su cuenta.');
        }
    }
}