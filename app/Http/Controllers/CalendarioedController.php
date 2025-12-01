<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalendarioedController extends Controller
{

    public function mostrarPaginaCalendarioed()
    {

        return view('calendarioed');
    }
 
    public function guardarCalendarioEd(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,pdf|max:10000'
            ]);

            $image = $request->file('image');

            // Ruta destino dentro de public
            $destinationPath = public_path('assets/calendario');

            // Eliminar cualquier imagen previa en la carpeta (reemplazo total)
            $existingFiles = glob($destinationPath . DIRECTORY_SEPARATOR . '*');
            if ($existingFiles) {
                foreach ($existingFiles as $file) {
                    if (is_file($file)) {
                        @unlink($file);
                    }
                }
            }

            // Guardar la nueva imagen con nombre determinístico
            $extension = $image->getClientOriginalExtension();
            $filename = 'Calendario Escolar.' . $extension;
            $image->move($destinationPath, $filename);


            return back()->with('success', 'Imagen actualizada correctamente.');
        } catch (\Exception $e) {
            // En caso de error, eliminar la imagen que se acaba de subir
            if (isset($image) && file_exists(public_path($image))) {
                unlink(public_path($image));
            }

            return back()->with('error', 'Error al actualizar la imagen: ' . $e->getMessage());
        }
    }


}   
