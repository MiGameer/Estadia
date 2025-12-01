<?php

namespace App\Http\Controllers;

use App\Models\User;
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
    public function save(Request $request)
    {
        // Crear un nuevo Administrador en la base de datos
        user::create([
            'name' => $request->nombre,
            'role' => 'admin',
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirigir con un mensaje de éxito
        return redirect()->route('login')->with('success', 'Administrador creado correctamente.');
    }
}