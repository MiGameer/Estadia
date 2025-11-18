<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function prueba()
    {
        return view('index'); // Asegúrate de tener esta vista en resources/views/index.blade.php
    }
}   