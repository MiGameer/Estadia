<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminContentController extends Controller
{
   // Mostrar el formulario de edición
   public function showAdminContent()
   {
       $content = [
           'main_content' => $this->getMainContent()
       ];
       
       return view('admin_content', $content);
   }

    // Actualizar el contenido
    public function updateContent(Request $request)
    {
        $validated = $request->validate([
            'main_content' => 'required|string|max:10000'
        ]);

        try {
            // Asegurar que el directorio existe
            Storage::disk('public')->makeDirectory('content');
            
            // Guardar contenido
            Storage::disk('public')->put(
                'content/main.html', 
                $validated['main_content']
            );

            return redirect()
                ->route('admin_content')
                ->with('success', 'Contenido actualizado correctamente.');
                
        } catch (\Exception $e) {
            Log::error('Error al actualizar contenido: '.$e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar el contenido');
        }
    }
    
    private function loadContent()
    {
        return [
            'main' => $this->getMainContent()
        ];
    }

   // Obtener el contenido principal
   private function getMainContent()
   {
       if (Storage::disk('public')->exists('content/main.html')) {
           return Storage::disk('public')->get('content/main.html');
       }
       
       return 'Bienvenidos a la Escuela Primaria Rubén Alanís González...';
   }
}