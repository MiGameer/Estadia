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
            $lista_anuncios = Storage::disk('local')->get("contented/anunciosed.html");
        }

         //recuperacion de elementos
        $lista_anuncios = [];
        $Ruta = "contented/anunciosed.json";

        if(Storage::disk('local')->exists($Ruta)) {
            $lista_anuncios = json_decode(Storage::disk('local')->get($Ruta), true);

        } 
       
       return view('anuncios',['lista_anuncios'=> $lista_anuncios]);
   }
}   