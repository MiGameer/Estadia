<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
    
class indexController extends Controller
{
    public function index()
    {
        return view('index');
    }
}