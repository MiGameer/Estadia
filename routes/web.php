<?php

use App\Http\Controllers\AnunciosController;
use App\Http\Controllers\IndexedController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\AnunciosedController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CondicionesInscripcionController;
use App\Http\Controllers\CondicionesInscripcionedController;
use App\Http\Controllers\ReglamentoController;
use App\Http\Controllers\ReglamentoedController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrearAdminController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (sin autenticación)
|--------------------------------------------------------------------------
*/

/// Rutas públicas

Route::get('/', [InicioController::class,'mostrarPaginaInicio'])->name('index');
Route::get('/index', [InicioController::class,'mostrarPaginaInicio'])->name('index');

Route::get('/ubicacion', function () {
    return view('ubicacion');
});

Route::get('/calendario', function () {
    return view('calendario');
});

Route::get('/reglamento', [ReglamentoController::class,'mostrarPaginaReglamento'])->name('reglamento');

Route::get('/condiciones_inscripcion', [CondicionesInscripcionController::class,'mostrarPaginaCondicionesinscripcion'])->name('condiciones_inscripcion');


Route::get('/semblanza', function () {
    return view('semblanza');
});

Route::get('/galeria_eventos', function () {
    return view('galeria_eventos');
});

Route::get('/anuncios', [AnunciosController::class,'mostrarPaginaAnuncios'])->name('anuncios');

//ADMIN
    // Mostrar el formulario de creación
    Route::get('/crear_admin', [CrearAdminController::class, 'create'])->name('crear.admin');

    // Guardar al Admin
    Route::post('/crear_admin', [CrearAdminController::class, 'save'])->name('crear.admin.save');


//RUTA DEL LOGIN
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(
    function(){
        Route::get('/p/indexed', [IndexedController::class,'mostrarPaginaIndexed'])->name('p.indexed');
    }
);
Route::middleware(['auth'])->group(
    function(){
        Route::post('/p/indexed', [IndexedController::class,'guardarindexed'])->name('guardar.indexed');
    }
);
Route::middleware(['auth'])->group(
    function(){
        Route::get('/p/reglamentoed', [ReglamentoedController::class,'mostrarPaginaReglamentoEd'])->name('p.reglamentoed');
        Route::post('/p/reglamentoed', [ReglamentoedController::class,'guardarReglamentoed'])->name('guardar.reglamentoed');
    }  
);
Route::middleware(['auth'])->group(
    function(){
        Route::get('/p/anunciosed', [AnunciosedController::class,'mostrarPaginaAnunciosEd'])->name('p.anunciosed');
        Route::post('/p/anunciosed', [AnunciosedController::class,'guardaranunciosed'])->name('guardar.anunciosed');  
    }
);


// //-- RUTAS QUE SON PARA EDICION --//

//     //INDEX EDITABLE
// Route::get('/p/indexed', [IndexedController::class,'mostrarPaginaIndexed'])->name('p.indexed');
// Route::post('/p/indexed', [IndexedController::class,'guardarindexed'])->name('guardar.indexed');

//     //REGLAMENTO EDITABLE
// Route::get('/p/reglamentoed', [ReglamentoedController::class,'mostrarPaginaReglamentoEd'])->name('p.reglamentoed');
// Route::post('/p/reglamentoed', [ReglamentoedController::class,'guardarReglamentoed'])->name('guardar.reglamentoed');

//     //CONDICION DE INSCRIPCION EDITABLE
// Route::get('/p/condiciones_inscripcioned', [CondicionesInscripcionedController::class,'mostrarPaginaCondicionesinscripcioned'])->name('p.condiciones_inscripcioned');
// Route::post('/p/condiciones_inscripcioned', [CondicionesInscripcionedController::class,'guardarCondicionesinscripcioned'])->name('guardar.condicionesinscripcioned');

//     //ANUNCIOS EDITABLE
// Route::get('/p/anunciosed', [AnunciosedController::class,'mostrarPaginaAnunciosEd'])->name('p.anunciosed');
// Route::post('/p/anunciosed', [AnunciosedController::class,'guardaranunciosed'])->name('guardar.anunciosed');

