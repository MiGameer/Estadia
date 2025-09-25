<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScriptDB extends Controller
{
    private $texto = "";

    //CREAR SUPERADMIN
            public function crearUsuarios()
        {
            $json = '[
                {
                    "id": 1,
                    "name": "Yisusss",
                    "email": "yisusss@gmail.com",
                    "password": "12345678",
                    "rol_id": 1,
                    "created_at": "2023-10-01 00:00:00",
                    "updated_at": "2023-10-01 00:00:00"
                },
            ]';
            $usuarios = json_decode($json);
            $texto = "";

            foreach ($usuarios as $usuario) {
                $email = $usuario->email;
                $bash_password = password_hash($usuario->password, PASSWORD_DEFAULT);

                $existe = DB::table('users')->where('email', $email)->exists();

                if (!$existe) {
                    try {
                        DB::table('users')->insert([
                            'name' => $usuario->name,
                            'email' => $email,
                            'password' => $bash_password,
                            'rol_id' => $usuario->rol_id,
                            'created_at' => $usuario->created_at,
                            'updated_at' => $usuario->updated_at
                        ]);
                        $texto .= 'Usuario ' . $usuario->name . ' creado correctamente. <br>';
                    } catch (\Exception $e) {
                        $texto .= 'Error al crear usuario ' . $usuario->name . ': ' . $e->getMessage() . '<br>';
                    }
                } else {
                    $texto .= 'Usuario ' . $usuario->name . ' ya existe. <br>';
                }
            }
            return $texto;
        
    }
}