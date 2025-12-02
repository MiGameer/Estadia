<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GalleryPost;
use Illuminate\Support\Facades\Storage;

class GaleriaEventosEDController extends Controller
{
    public function mostrarPaginaGaleriaEventosEd()
    {
        $posts = GalleryPost::latest()->get();
        return view('galeria_eventosed', compact('posts'));
    }

    public function guardarGaleriaEventosEd(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $paths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file->isValid()) {
                    $path = Storage::disk('public_folder')->putFile('gallery', $file);
                    $paths[] = $path;
                }
            }
        }

        GalleryPost::create([
            'title' => $request->input('title'),
            'images' => $paths,
        ]);

        return redirect()->route('p.galeria_eventosed')->with('success', 'Galería de eventos guardada correctamente.');
    }

    public function eliminarGaleriaEventosEd($id)
    {
        $post = GalleryPost::findOrFail($id);
        if (!empty($post->images) && is_array($post->images)) {
            foreach ($post->images as $path) {
                Storage::disk('public_folder')->delete($path);
            }
        }
        $post->delete();
        return redirect()->route('p.galeria_eventosed')->with('success', 'Post eliminado correctamente.');
    }

}

