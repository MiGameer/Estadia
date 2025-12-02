<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GalleryPost;

class GaleriaEventosController extends Controller
{
    public function mostrarPaginaGaleriaEventos()
    {
        $posts = GalleryPost::latest()->get();
        return view('galeria_eventos', compact('posts'));
    }
}
