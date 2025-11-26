<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
   // Funcion para mostarar la vista del controlador
    public function showLoginForm()
    {
        return view("login");
    }

    //funcion para la logica del inicio de sesion
      public function login(Request $request)
    {
        //validacion de los datos
        $validate=$request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        //recuperar las credenciales
        $sesion = [
            'email' =>$request->get('email'),
            'password' =>$request->get('password'),
        ];

        Log::alert("Validaciones correctas: " . json_encode($validate));
        Log::alert("Las credenciales son: " . json_encode($sesion));
        

        Log::info('Intento de login por el usuario: ' . Auth::attempt($sesion)? 'exito': 'fallido' );

        //revisar las credenciales
            if(Auth::attempt($sesion)){
                Log::alert("entra al if");
                //generar una sesion
                $request->session()->regenerate();
                //redirigimos al usuraio a la ruta que queria acceder
                return redirect()->intended('/p/indexed');
                Log::alert("pasa por aqui");
            }

        Log::alert("sale del if");

        //si las credenciales no corresponden
        return back()->withErrors([
            "email" => "El Email o La Contraseña No Son Correctos."
        ])->onlyInput('email');
        
    }
}

  // Log::alert("Validaciones correctas: " . json_encode($));
