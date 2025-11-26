<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

class AnunciosController extends Controller
{
    public function mostrarPaginaAnuncios()
   {   
        //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/anunciosed.html")) {

            //recuperar el contenido de anunciosed
            $contenidoanuncios = Storage::disk('local')->get("contented/anunciosed.html");
        }
       
       return view('anuncios',['contenidoanuncios'=> $contenidoanuncios]);
   }
}   