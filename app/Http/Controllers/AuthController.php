<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
    $datos = $request->validate([
        'nombre'         => ['required','string','max:255'],
        'apellido'       => ['required','string','max:255'],
        'telefono'       => ['required','string','max:10'],
        'email'          => ['required','string','email','max:255','unique:users,email'],
        'calle'          => ['required','string','max:255'],
        'numero'         => ['required','string','max:255'],
        'nombre_usuario' => ['required','string','max:30','unique:users,name'],
        'contrasena'     => ['required', 'string', Password::min(8)],
    ],
    [
     // Nombre
    'nombre.required'         => 'El nombre es obligatorio.',
    'nombre.max'              => 'El nombre no puede tener más de 255 caracteres.',

    // Apellido
    'apellido.required'       => 'El apellido es obligatorio.',
    'apellido.max'            => 'El apellido no puede tener más de 255 caracteres.',

    // Teléfono
    'telefono.required'       => 'El teléfono es obligatorio.',
    'telefono.max'            => 'El teléfono no puede tener más de 20 caracteres.',

    // Email
    'email.required'          => 'El correo electrónico es obligatorio.',
    'email.email'             => 'El formato del correo electrónico no es válido.',
    'email.max'               => 'El correo electrónico no puede tener más de 255 caracteres.',
    'email.unique'            => 'Este correo electrónico ya está registrado.',

    // Calle
    'calle.required'          => 'La calle es obligatoria.',
    'calle.max'               => 'La calle no puede tener más de 255 caracteres.',

    // Número
    'numero.required'         => 'El número de la dirección es obligatorio.',
    'numero.max'              => 'El número no puede tener más de 255 caracteres.',

    // Nombre de Usuario
    'nombre_usuario.required' => 'El nombre de usuario es obligatorio.',
    'nombre_usuario.max'      => 'El nombre de usuario no puede tener más de 255 caracteres.',
    'nombre_usuario.unique'   => 'Este nombre de usuario ya está en uso por otra persona.',

    // Contraseña
    'contrasena.required'     => 'La contraseña es obligatoria.',
    'contrasena.min'          => 'La contraseña debe tener al menos 8 caracteres.',

    ]);

    $user = User::create([
        'name'              => $datos['nombre_usuario'],
        'name_complete'     => $datos['nombre'] . ' ' . $datos['apellido'],
        'direccion'         => $datos['calle'] . ' ' . $datos['numero'],
        'telefono'          => $datos['telefono'],
        'email'             => $datos['email'],
        'password'          => $datos['contrasena'],
        'id_rol'            => 2, // 2 = Cliente
        'id_estado_usuario' => 1, // 1 = Activo
    ]);
    
     $request->session()->regenerate();
    return redirect()->route('login')->with('success', 'Registro exitoso. Por favor, inicia sesión con tus datos.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showLoginAdmin()
    {
        return view('auth.loginAdmin');
    }

/**
     * LOGIN EXCLUSIVO PARA CLIENTES
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','string','email'],
            'password' => ['required','string'],
        ]);

        // forzamos a que Auth::attempt valide que el usuario tenga id_rol = 2 (Cliente)
        if (Auth::attempt(array_merge($credentials, ['id_rol' => 2]), $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->id_estado_usuario == 2) {
                Auth::logout();
                return redirect()->back()->withErrors([
                    'email' => 'Tu cuenta fue suspendida. Comunícate con soporte para más información.'
                ]);
            }

            $request->session()->regenerate();
            return redirect()->route('frontend.home')->with('success', 'Inicio de sesión exitoso. ¡Bienvenido de nuevo!');
        }

        return back()->withErrors([
            'email' => 'Las credenciales no pertenecen a un cliente registrado o son incorrectas.',
        ])->onlyInput('email');
    }

    /**
     * lOGIN EXCLUSIVO PARA ADMINISTRADORES 
     */
    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // forzamos a que Auth::attempt valide que el usuario tenga id_rol = 1 (Admin)
        if (Auth::attempt(array_merge($credentials, ['id_rol' => 1]))) {
            $user = Auth::user();

            if ($user->id_estado_usuario == 2) {
                Auth::logout();
                return redirect()->back()->withErrors([
                    'email' => 'Tu cuenta de administrador está deshabilitada.'
                ]);
            }

            $request->session()->regenerate();
            //cambiar la ruta de redirección a la ruta del panel de administración
            return redirect()->route('admin.dashboard')->with('success', 'Inicio de sesión exitoso. ¡Bienvenido al panel, Admin!');
        }

        return back()->withErrors([
            'email' => 'Acceso denegado. No tienes permisos de administrador en esta sección.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('frontend.home')->with('success', 'Sesión cerrada exitosamente. ¡Hasta luego!');
    }
}
