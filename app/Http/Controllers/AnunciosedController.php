<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnunciosedController extends Controller
{
    //funcion para mostrar el formulario de edición de indexed
    public function mostrarPaginaAnunciosEd()
    {
         //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/anunciosed.json")) {

            //recuperar el contenido de anunciosed
            $lista_anuncios = Storage::disk('local')->get("contented/anunciosed.json");
        }

        //obtener los datos guardados del json
        $lista_anuncios = [];
        $Ruta = "contented/anunciosed.json";
        if(Storage::disk('local')->exists($Ruta)) {
            $lista_anuncios = json_decode(Storage::disk('local')->get($Ruta), true);
            
        } 
        
       return view('anunciosed',['lista_anuncios'=> $lista_anuncios]);
   }

   //funcion para agregar elementos
    public function agregarAnuncios (Request $request){

        //validar los campos del formulario
        $request->validate([
            'anuncio' => 'required|string'
        ]);      

        //obtener los datos guardados del json
        $lista_anuncios = [];
        $Ruta = "contented/anunciosed.json";
        if(Storage::disk('local')->exists($Ruta)) {
            $lista_anuncios = json_decode(Storage::disk('local')->get($Ruta), true);

        } 

        //agregar un nuevo elemento
        $lista_anuncios[]=$request->input('anuncio');
        Storage::disk('local')->put($Ruta, json_encode($lista_anuncios));

        return redirect()->back()->with('mensaje', 'Anuncio Guardado Correctamente. ');

    }

    public function eliminarAnuncios($indice){

        //obtener los datos guardados del json
        $lista_anuncios = [];
        $Ruta = "contented/anunciosed.json";
        if(Storage::disk('local')->exists($Ruta)) {
            $lista_anuncios = json_decode(Storage::disk('local')->get($Ruta), true);
           

        } 
        //Eliminar el elemento que esta por indice
        if(isset($lista_anuncios[$indice])){
            unset($lista_anuncios[$indice]);
            $lista_anuncios = array_values($lista_anuncios);
            Storage::disk('local')->put($Ruta,json_encode($lista_anuncios));
        }

        return redirect()->back()->with('mensaje', 'Anuncio Eliminado Correctamente. ');

    }
}
