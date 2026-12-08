<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('id_rol', 1);

        if ($request->filled('buscar')) {
            $termino = trim($request->buscar);
            $query->where(function ($q) use ($termino) {
                $q->where('email', 'like', "%{$termino}%")
                  ->orWhere('name', 'like', "%{$termino}%")
                  ->orWhere('name_complete', 'like', "%{$termino}%");
            });
        }

        $admins = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.controlDeAdmins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.controlDeAdmins.create');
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
            'id_rol'            => 1,
            'id_estado_usuario' => 1,
        ]);

        return redirect()->route('admins.index')->with('success', 'Administrador creado correctamente.');
    }

    public function show(User $admin)
    {
          if ($admin->id_rol != 1) {
            return redirect()->route('admins.index')->with('error', 'El usuario seleccionado no es un administrador.');
        }

        return view('admin.controlDeAdmins.show', compact('admin'));
    }

    public function edit(User $admin)
    {
        if ($admin->id_rol != 1) {
            return redirect()->route('admins.index')->with('error', 'El usuario seleccionado no es un administrador.');
        }

        return view('admin.controlDeAdmins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin)
    {
        if ($admin->id_rol != 1) {
            return redirect()->route('admins.index')->with('error', 'El usuario seleccionado no es un administrador.');
        }

        if ($request->has('accion_estado')) {
            $request->validate([
                'id_estado_usuario' => 'required|in:1,2',
            ]);

            if ((int) $request->id_estado_usuario === 2) {
                if (Auth::id() === $admin->id) {
                    return redirect()->back()->with('error', 'No podés suspender tu propia cuenta de administrador mientras tenés la sesión activa.');
                }

                if (User::where('id_rol', 1)->where('id_estado_usuario', 1)->count() <= 1) {
                    return redirect()->back()->with('error', 'No se puede suspender al único administrador activo del sistema.');
                }
            }

            $admin->update([
                'id_estado_usuario' => $request->id_estado_usuario,
            ]);

            $texto = $request->id_estado_usuario == 1 ? 'activado' : 'suspendido';
            return redirect()->back()->with('success', "El administrador fue {$texto} correctamente.");
        }

        $request->validate([
            'name_complete' => 'required|string|max:50',
            'telefono'      => 'required|numeric|digits:10',
            'email'         => 'required|email|unique:users,email,' . $admin->id,
            'direccion'     => 'required|string|max:100',
            'name'          => 'required|alpha_num|min:3|max:30|unique:users,name,' . $admin->id,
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

        $admin->name_complete = $request->name_complete;
        $admin->direccion     = $request->direccion;
        $admin->telefono      = $request->telefono;
        $admin->email         = $request->email;
        $admin->name          = $request->name;
        $admin->id_rol        = 1;

        try {
            $admin->save();

            return redirect()->route('admins.index')->with('success', 'Administrador actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['admin' => 'Error al actualizar el administrador. Por favor, inténtalo de nuevo.']);
        }
    }

    public function destroy(User $admin)
    {
  if ($admin->id_rol != 1) {
            return redirect()->route('admins.index')->with('error', 'El usuario seleccionado no es un administrador.');
        }
        if (Auth::id() === $admin->id) {
            return redirect()->back()->with('error', 'No podés eliminar tu propia cuenta de administrador mientras tenés la sesión activa.');
        }

        if (User::where('id_rol', 1)->count() <= 1) {
            return redirect()->back()->with('error', 'No se puede eliminar al único administrador del sistema.');
        }

        try {
            $admin->delete();

            return redirect()->route('admins.index')->with('success', 'Administrador eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'No se pudo eliminar el administrador.');
        }
    }
}