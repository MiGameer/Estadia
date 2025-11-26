<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

class InicioController extends Controller
{
    public function mostrarPaginaInicio()
   {   
        //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/indexed.html")) {

            //recuperar el contenido de indexed
            $contenidoindex = Storage::disk('local')->get("contented/indexed.html");
            
        }
     
       return view('index',['contenidoindex'=> $contenidoindex]);
   }
}   