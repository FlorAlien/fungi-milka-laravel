<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PerfilController extends Controller
{
    /*
     * Controller de Perfil
     */

    /**
     * Perfil del cliente con su historial de pedidos.
     */
    public function index(Request $request)
    {
        $usuario = $request->user();

        $pedidos = $usuario->pedidos()
            ->with(['productos', 'estado'])
            ->orderByDesc('fecha_pedido')
            ->get();

        return view('frontend.perfil', compact('usuario', 'pedidos'));
    }

    public function edit(Request $request)
    {
        return view('frontend.editperfil', ['usuario' => $request->user()]);
    }

    public function update(Request $request)
    {
        $usuario = $request->user();

      
        // Rule::unique(...)->ignore(id) permite conservar tu propio email/usuario sin que diga "ya existe".
        $datos = $request->validate([
            'name_complete' => ['required', 'string', 'max:50'],
            'telefono'      => ['required', 'numeric', 'digits:10'],
            'email'         => ['required', 'email', Rule::unique('users', 'email')->ignore($usuario->id)],
            'direccion'     => ['required', 'string', 'max:100'],
            'name'          => ['required', 'alpha_num', 'min:3', 'max:30', Rule::unique('users', 'name')->ignore($usuario->id)],
            'contrasena'    => ['nullable', 'string', 'min:8'], // opcional: solo si quiere cambiarla
        ], [
            'name_complete.required' => 'El nombre completo es obligatorio.',
            'name_complete.max'      => 'El nombre completo no puede tener más de 50 caracteres.',
            'telefono.required'      => 'El teléfono es obligatorio.',
            'telefono.numeric'       => 'El teléfono debe contener solo números.',
            'telefono.digits'        => 'El teléfono debe tener exactamente 10 dígitos.',
            'email.required'         => 'El correo electrónico es obligatorio.',
            'email.email'            => 'Debes ingresar un correo electrónico válido.',
            'email.unique'           => 'Este correo electrónico ya está registrado.',
            'direccion.required'     => 'La dirección es obligatoria.',
            'direccion.max'          => 'La dirección no puede tener más de 100 caracteres.',
            'name.required'          => 'El nombre de usuario es obligatorio.',
            'name.alpha_num'         => 'El nombre de usuario solo puede contener letras y números.',
            'name.min'               => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'name.max'               => 'El nombre de usuario no puede tener más de 30 caracteres.',
            'name.unique'            => 'Este nombre de usuario ya está en uso.',
            'contrasena.min'         => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        // La contraseña solo se cambia si escribió una nueva (el modelo User la encripta solo, por el cast 'hashed')
        if (! empty($datos['contrasena'])) {
            $datos['password'] = $datos['contrasena'];
        }
        unset($datos['contrasena']);

        // No tocamos id_rol ni id_estado_usuario: desde el perfil nadie puede cambiar su rol ni su estado.
        $usuario->update($datos);

        return redirect()->route('perfil.index')->with('success', 'Perfil actualizado correctamente.');
    }

    /**
     * "Borrar cuenta": no se elimina, se deshabilita (estado 2 = suspendido).
     * AuthController::login ya impide entrar a las cuentas con ese estado.
     */
    public function desactivar(Request $request)
    {
        $request->user()->update(['id_estado_usuario' => 2]);

        Auth::logout();

        // Invalidar la sesión y regenerar el token CSRF por seguridad
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Tu cuenta ha sido deshabilitada. Si deseas reactivarla, contacta al soporte.');
    }
}