<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class CalendarioController extends Controller
{
     public function mostrarPaginaCalendario()
   {   
    
       return view('calendario'); 

   }

}
