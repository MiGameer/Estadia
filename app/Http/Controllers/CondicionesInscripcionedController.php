<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class CondicionesInscripcionedController extends Controller
{
    // funcion para mostrar el formulario de edición de la condiciones de inscripcion
    public function mostrarPaginaCondicionesinscripcioned()
    {
        //comprobar si mi archivo existe
        if (Storage::disk('local')->exists("contented/condiciones_inscripcioned.html")) {

            //recuperar el contenido de condiciones de inscripcion
            $contenidocondicionesinscripcion = Storage::disk('local')->get("contented/condiciones_inscripcioned.html");
        } else {
            $contenidocondicionesinscripcion = '<br>
        <h2> PAPELERÍA PARA INSCRIPCIÓN DE NUEVO INGRESO <br>  1° GRADO <br> COPIAS </h2>
        
        <p>
            ☑ ACTA DE NACIMIENTO <br>
            ☑ CONSTANCIA DE PREESCOLAR <br>
            ☑ CARTILLA DE VACUNACIÓN <br>
            ☑ INE (PADRE O MADRE) <br>
            ☑ COMPROBANTE DE DOMICILIO <br>
            ☑ DOS NÚMEROS DE TELÉFONO <br>
        </p>
  
        <hr>

        <h2> PAPELERÍA PARA INSCRIPCIÓN DE INGRESO <br>  2° a 6° GRADO <br> COPIAS </h2>

        <p>
            ☑ ACTA DE NACIMIENTO <br>
            ☑ CURP <br>
            ☑ CALIFICACION DEL CICLO ANTERIOR <br>
            ☑ INE (PADRE O MADRE) <br>
            ☑ COMPROBANTE DE DOMICILIO <br>
            ☑ DOS NÚMEROS DE TELÉFONO <br>
        </p>
        <br>';
        }

        return view('condiciones_inscripcioned', ['contenidocondicionesinscripcion' => $contenidocondicionesinscripcion]);
    }

    //funcion para guardar el condiciones de inscripcion editable
    public function guardarcondicionesinscripcioned(Request $request)
    {

        //validando los datos
        $request->validate([
            'mensajecondicionesinscripcion' => 'required|string'
        ]);
        // Log::alert("Validaciones correctas: " . json_encode($validate));
        //recuperar el mensaje
        $mensajecondicionesinscripcion = $request->input('mensajecondicionesinscripcion');

        try {

            //guardar nuestro archivo de mensaje
            Storage::disk('local')->put("contented/condiciones_inscripcioned.html", $mensajecondicionesinscripcion);
            // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => true, "mensaje" => 'Guardado Exitosamente.']);
        } catch (\Exception $e) {
            // redireccionamiento a la pagina de origen
            return redirect()->back()->with("Resultado", ["estatus" => false, "mensaje" => 'No se guardo correctamente.' . $e->getMessage()]);
        }
    }
}
