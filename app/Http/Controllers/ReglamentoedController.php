<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReglamentoedController extends Controller
{
     // funcion para mostrar el formulario de edición del reglamentoed
   public function mostrarPaginaReglamentoEd ()
   {   
        //comprobar si mi archivo existe
        if(Storage::disk('local')->exists("contented/reglamentoed.html")) {

            //recuperar el contenido de reglamentoed
            $contenidoreglamento  = Storage::disk('local')->get("contented/reglamentoed.html");
        }
       else{
        $contenidoreglamento  = ' <br>
    <h2> REGLAME INTERNO AL QUE SE COMPROMETE A CUMPLIR EL ALUMNO INSCRITO EN ESTA INSTITUCIÓN EDUCATIVA </h2>

    <p>

    <b>1.   </b>La hora de entrada es a la 1:00pm, por lo cual el alumno debe presentarse en el plantel de lunes a viernes, 10 minutos antes de dicha hora. 
     <u><b>SE TENDRA 10 MINUTOS DE TOLERANCIA POR LO QUE LA PUERTA DE ENTRADA SE CERRARA A LA 1:10PM</b></u>
    
    <br>
    <br>

    <b>2.   </b>Todos los alumnos deberán asistir con puntualidad y regularidad a sus clases ya que de no hacerlo afectara sus calificacion. Si un alumno tiene más de 10% de faltas
    al mes sin justificar puede ser dado de baja. Si por algún motivo tiene necesidades de falta, el padre de familia o tutor deberá justificar la falta con el maestro u autoridad
    próxima.
    
    <br>
    <br>

    <b>3.   </b>Sobre el cumplimiento del uso del uniforme: <u><b> LOS DÍAS LUNES, MIÉRCOLES Y VIERNES UNIFORME DE GALA, MARTES Y JUEVES UNIFORME DEPORTIVO A EXCEPCIÓN DEL DÍA QUE LES TOQUE EDUCACIÓN FÍSICA. </b></u>
    <br><u><b>VARONES:</b></u> Uniforme De Gala: pantalón en tono gris, camisa blanca, chaleco a cuadros (gris, rojo y negro), corbata roja y zapatos negros.
    Uniforme Deportivo: short gris, playera deportiva en tono rojo y tenis blanco. <u><b>PRESENTACION PERSONAL,</u> corte de cabello natural <u>NO ESTILIZADO,</u> bien aseado y uniforme limpio a diario.</b> 
    <br>
    <u><b>SEÑORITAS:</b></u> Uniforme De Gala: falda de tablones a cuadros (gris, rojo y negro), blusa blanca, chaleco rojo, calcetas largas blancas, zapatos negros.
    <u><b> PRESENTACION PERSONAL,</b></u> cabello <u><b> TOTALMENTE RECOGIDO </b></u> con una dona o moño blanco o rojo, <u><b>NO</b></u> pintada, bien aseadas, <u><b>SIN MAQUILLAJE, UÑAS CORTAS SIN PINTAR</b></u> y sin adornos ostentosos
    o llamativos (aretes grandes, collares, pulseras, etc.)
    
    <br>
    <br>

    <b>4.   </b>La hora de salida es a las 5:30pm grupos de 1ero y 2do. grado, y 5:40pm grupos de 3ro. a 6to. grado, <u><b>DEBERAN DE LLEGAR DE MANERA PUNTUAL LOS PADRES DE FAMILIA POR LOS ALUMNOS PUES SOLO HABRÁ 10 MINUTOS DE TOLERANCIA,</b></u>
    de igual manera los alumnos deberán retirarse inmediatamente a su casa y no quedarse en los alrededores del plantel.

    <br>
    <br>

    <u><b>5.</b>   Las Rencillas en la escuela y/o sus alrededores, asi como la mala conducta del alumno será motivo de sanción por las autoridades del plantel, siguiendo los lineamientos establecidos, DARÁ CAMBIO DE ESCUELA <u> </u></u>

     <br>
     <br>
     
     <b>6.  PROHIBIDO TRAER A LA ESCUELA: CELULAR, IPOD, MP3, TABLET, IPAD U OTRO APARATO ELECTRÓNICO QUE REPRODUZCA MÚSICA, TOME FOTOGRAFÍAS O VIDEO, DICHO OBJETO SE LE RECOGERÁ AL ALUMNO QUE INCUMPLA ESTA REGLA Y <u>SE LE REGRESARA HASTA EL MES DE JUNIO.</u></b>

    <br>
    <br>

    <b>7.   </b> El alumno deberá preparar sus clases, <b><u>REALIZAR SUS TAREAS, TRAER SUS LIBROS, LIBRETAS Y DEMAS MATERIALES COMPLETOS Y EN BUEN ESTADO,</u></b> diariamente de acuerdo a su horario previamente establecido.

    <br>
    <br>

    <b>8.   </b> Queda estrictamente prohibido ingresar al plantel con objetos punzocortantes (exactos, tijeras de punta, navajas, cuchillos, etc.) u otros objetos que impidan y/o distraigan su aprendizaje.

    <br>
    <br>

    <b>9.   <u>EL ALUMNO SE COMPROMETE A RESPETAR A SUS MASTROS, SUS COMPAÑEROS Y AL PERSONAL QUE LABORA EN ESTA INSTITUCIÓN, ASÍ COMO A TENER UNA BUENA CONDUCTA EN EL SALÓN DE CLASES, DENTRO Y FUERA DE LOS ALREDEDORES DEL PLANTEL,
        A CUIDAR Y CONSERVAR EN BUEN ESTADO LAS INSTALACIONES, SI SE LES SORPRENDIERA RAYANDO Y/O DESTRUYENDO PAREDES, BANCOS, PUERTAS O CUALQUIER OTRO MOBILIARIO, PAGARÁ LOS DAÑOS OCASIONADOS Y SERÁ MOTIVO DE SANCIÓN POR LAS AUTORIDADES DEL PLANTEL,
        SIGUIENDO LAS LINEAMIENTOS ESTABLECIDOS.</u></b>

    <br>
    <br>
    
    <b>10.  </b>Si el alumno necesita retirarse antes de la hora de salida es necesario que <b><u>EL PADRE DE FAMILIA O TUTOR SE PRESENTE EN LA ESCUELA CON UNA IDENTIFICACIÓN A SOLICITAR EL PERMISO PERSONALMENTE.</u></b>

    </p>';
       }

       return view('reglamentoed',['contenidoreglamento'=> $contenidoreglamento]);
   }

   //funcion para guardar el reglamento editable
    public function guardarReglamentoed (Request $request)
   { 

        //validando los datos
         $request->validate([
            'mensajereglamento' => 'required|string'
        ]);

         //recuperar el mensaje
        $mensajereglamento = $request->input('mensajereglamento');

    try {

        //guardar nuestro archivo de mensaje
            Storage::disk('local')->put("contented/reglamentoed.html", $mensajereglamento);
           
        // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => true, "mensaje" => 'Guardado Exitosamente.']);

    } catch (\Exception $e) {

        // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => false, "mensaje" => 'No se guardo correctamente.' . $e->getMessage()]);

    }
  
   }
}
