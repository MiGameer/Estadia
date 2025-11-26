<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class CondicionesInscripcionController extends Controller
{
     public function mostrarPaginaCondicionesinscripcion()
   {    
       
        //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/condiciones_inscripcioned.html")) {
            
            //recuperar el contenido de las condiciones de inscripcion
            $contenidocondicionesinscripcion = Storage::disk('local')->get("contented/condiciones_inscripcioned.html");

        }
       return view('condiciones_inscripcion',['contenidocondicionesinscripcion'=> $contenidocondicionesinscripcion]);
   }
}
