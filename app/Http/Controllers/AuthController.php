<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Funcion para mostarar la vista del controlador
    public function showLoginForm()
    {
        return view("login");
    }

    public function mostrarPaginaCambioContraseña()
    {
        return view("cambiarpassword");
    }


    //funcion para la logica del inicio de sesion
    public function login(Request $request)
    {
        //validacion de los datos
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        //recuperar las credenciales
        $sesion = [
            'email' => $request->get('email'),
            'password' => $request->get('password'),
        ];

        // Guardar el resultado del intento de autenticación
        $loginExitoso = Auth::attempt($sesion);

        //revisar las credenciales
        if ($loginExitoso) {
            //generar una sesion
            $request->session()->regenerate();
            //redirigimos al usuario a la ruta que queria acceder
            return redirect()->intended('/p/indexed');
        }

        //si las credenciales no corresponden
        return back()->withErrors([
            "email" => "El Email o La Contraseña No Son Correctos."
        ])->onlyInput('email');
    }


    //funcion para cambiar la contraseña

    public function cambiarpassword(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'contraseña_actual' => 'required|string',
            'nuevo_password' => 'required|string|confirmed|min:8',
        ]);

        $user = $request->user();

        // Verificar que la contraseña actual coincida
        if (!Hash::check($request->input('contraseña_actual'), $user->password)) {
            return back()->withErrors(['contraseña_actual' => 'La contraseña actual no es correcta.']);
        }

        // Verificar que la nueva contraseña no sea la misma que la anterior
        if (Hash::check($request->input('nuevo_password'), $user->password)) {
            return back()->with('error', 'La nueva contraseña no puede ser igual a la anterior.');
        }

        // Actualizar la contraseña de forma segura
        $user->password = Hash::make($request->input('nuevo_password'));
        $user->save();

        //cerrar sesion
        Auth::logout();

        //invalidar la sesione generada
        $request->session()->invalidate();

        //restablecer los tokens generados para la sesion
        $request->session()->regenerateToken();

        //redirigui hacia el index
        return redirect('/index');
    }


    //funcion para cerrar sesion

    public function logout(Request $request)
    {

        //cerrar sesion
        Auth::logout();

        //invalidar la sesione generada
        $request->session()->invalidate();

        //restablecer los tokens generados para la sesion
        $request->session()->regenerateToken();

        //redirigui hacia el index
        return redirect('/index');
    }
}
  // Log::alert("Validaciones correctas: " . json_encode($));
