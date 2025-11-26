<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class ReglamentoController extends Controller
{
     public function mostrarPaginaReglamento()
   {   
        //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/reglamentoed.html")) {

            //recuperar el contenido de indexed
            $contenidoreglamento = Storage::disk('local')->get("contented/reglamentoed.html");
            
        }
     
       return view('reglamento',['contenidoreglamento'=> $contenidoreglamento]);
   }
}
