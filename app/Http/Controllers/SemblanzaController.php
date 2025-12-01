<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SemblanzaController extends Controller
{
    public function mostrarPaginaSemblanza()
   {   
        //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/semblanzaed.html")) {

            //recuperar el contenido de indexed
            $contenidosemblanza = Storage::disk('local')->get("contented/semblanzaed.html");
            
        }
     
       return view('semblanza',['contenidosemblanza'=> $contenidosemblanza]);
   }
}
