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
        if(Storage::disk('local')->exists("contented/anunciosed.html")) {

            //recuperar el contenido de anunciosed
            $contenidoanuncios = Storage::disk('local')->get("contented/anunciosed.html");
        }
     
       return view('anunciosed',['contenidoanuncios' => $contenidoanuncios]);
   }

   //funcion para guardar el anuncios editable
    public function guardaranunciosed (Request $request)
   { 

        //validando los datos
         $request->validate([
            'mensajeanuncios' => 'required|string'
        ]);

         //recuperar el mensaje
        $mensajeanuncios = $request->input('mensajeanuncios');

    try {

        //guardar nuestro archivo de mensaje
            Storage::disk('local')->put("contented/anunciosed.html", $mensajeanuncios);
           
        // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => true, "mensaje" => 'Guardado Exitosamente.']);

    } catch (\Exception $e) {

        // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => false, "mensaje" => 'No se guardo correctamente.' . $e->getMessage()]);

    }
  
     
   
   }
}
