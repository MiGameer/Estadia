<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CtrAnuncios extends Controller
{
    //
    public function mostrarPaginaAnuncios()
    {
        return view('anuncios');
    }
}
