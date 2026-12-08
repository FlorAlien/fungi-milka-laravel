<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        return view('frontend.contacto');
    }

    public function enviar(Request $request)
    {
        $request->validate([
            'nombre'     => 'required|string|max:100',
            'apellido'   => 'required|string|max:100',
            'telefono'   => 'required|string|max:20',
            'email'      => 'required|email|max:255',
            'comentario' => 'required|string|min:5|max:1000',
        ], [
            'nombre.required'     => 'El nombre es obligatorio.',
            'apellido.required'   => 'El apellido es obligatorio.',
            'telefono.required'   => 'El teléfono es obligatorio.',
            'email.required'      => 'El correo electrónico es obligatorio.',
            'email.email'         => 'Por favor ingresá un correo electrónico válido.',
            'comentario.required' => 'Escribí tu consulta o comentario.',
            'comentario.min'      => 'El comentario debe tener al menos 5 caracteres.',
        ]);

        return redirect()->route('frontend.contacto')
            ->with('success', '¡Gracias por escribirnos! Recibimos tu mensaje y nos pondremos en contacto pronto.');
    }
}