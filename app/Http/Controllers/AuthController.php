<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Método para mostrar el formulario de login
    public function showLoginForm()
    {
        return view('login'); // Vista del formulario de login
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $userExists = User::where('email', $request->email)->exists();
        $adminExists = Admin::where('email', $request->email)->exists();

        if (!$userExists && !$adminExists) {
            return redirect()->route('login')->with('error', 'El Correo no está registrado.');
        }

        // Autenticar admin
        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->route('admin.content'); // Nueva ruta para el panel de admin
        }
        
        return redirect()->route('login')->with('error', 'Contraseña incorrecta.');
    }

    // Método para cerrar sesión
    public function logout(Request $request)
    {

        // Cerrar sesión del admin (si está autenticado)
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        // Invalidar la sesión y regenerar el token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirigir a la página principal
        return redirect('/admin_content');
    }
}