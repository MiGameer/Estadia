<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IndexedController extends Controller
{
   // funcion para mostrar el formulario de edición de indexed
   public function mostrarPaginaIndexed ()
   {   
        //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/indexed.html")) {

            //recuperar el contenido de indexed
            $contenidoindex = Storage::disk('local')->get("contented/indexed.html");
        }
       else{
        $contenidoindex = 'Bienvenidos a la Escuela Primaria Rubén Alanís González, un lugar donde la educación y el desarrollo integral de nuestros estudiantes son nuestra prioridad. Desde nuestra fundación, nos hemos comprometido a ofrecer un entorno educativo que fomente la curiosidad, la creatividad y el respeto. En nuestra escuela, creemos que cada niño es único y tiene un potencial infinito. Por eso, nuestro equipo de docentes altamente capacitados trabaja con dedicación para proporcionar una enseñanza de calidad que se adapta a las necesidades de cada estudiante. Fomentamos el aprendizaje a través de métodos innovadores, actividades lúdicas y proyectos que involucran a la comunidad. Valoramos la colaboración entre padres, maestros y estudiantes, ya que consideramos que el apoyo familiar es fundamental para el éxito académico y emocional de nuestros alumnos. Además, promovemos valores como la solidaridad, la responsabilidad y el trabajo en equipo, preparando a nuestros estudiantes no solo para el futuro académico, sino también para convertirse en ciudadanos comprometidos y respetuosos.';
       }

       return view('indexed',['contenidoindex'=> $contenidoindex]);
   }

   //funcion para guardar el index editable
    public function guardarindexed (Request $request)
   { 

        //validando los datos
         $request->validate([
            'mensajeindex' => 'required|string'
        ]);

         //recuperar el mensaje
        $mensajeindex = $request->input('mensajeindex');

    try {

        //guardar nuestro archivo de mensaje
            Storage::disk('local')->put("contented/indexed.html", $mensajeindex);
           
        // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => true, "mensaje" => 'Guardado Exitosamente.']);

    } catch (\Exception $e) {

        // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => false, "mensaje" => 'No se guardo correctamente.' . $e->getMessage()]);

    }
  
   }
}    