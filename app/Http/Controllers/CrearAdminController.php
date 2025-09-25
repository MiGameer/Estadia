<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CrearAdminController extends Controller
{
    // Método para mostrar el formulario de crear un Administrador
    public function create()
    {
        return view('crear_admin'); // Vista del formulario
    }

    // Método para guardar el Administrador en la base de datos
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'El correo electrónico ya ha sido registrado.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        // Crear un nuevo Administrador en la base de datos
        Admin::create([
            'nombre' => $request->nombre,
            'cargo' => $request->cargo,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirigir con un mensaje de éxito
        return redirect()->route('login')->with('success', 'Administrador creado correctamente.');
    }
}