<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\IndexedController;
use App\Http\Controllers\AnunciosController;
use App\Http\Controllers\SemblanzaController;
use App\Http\Controllers\AnunciosedController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\CrearAdminController;
use App\Http\Controllers\ReglamentoController;
use App\Http\Controllers\SemblanzaedController;
use App\Http\Controllers\CalendarioedController;
use App\Http\Controllers\ReglamentoedController;
use App\Http\Controllers\CondicionesInscripcionController;
use App\Http\Controllers\CondicionesInscripcionedController;
use App\Http\Controllers\GaleriaEventosController;
use App\Http\Controllers\GaleriaEventosEDController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (sin autenticación)
|--------------------------------------------------------------------------
*/

/// Rutas públicas

Route::get('/', [IndexController::class, 'mostrarPaginaInicio'])->name('index');
Route::get('/index', [IndexController::class, 'mostrarPaginaInicio'])->name('index');

Route::get('/ubicacion', function () {
    return view('ubicacion');
});

Route::get('/calendario', [CalendarioController::class, 'mostrarPaginaCalendario'])->name('calendario');

Route::get('/reglamento', [ReglamentoController::class, 'mostrarPaginaReglamento'])->name('reglamento');

Route::get('/condiciones_inscripcion', [CondicionesInscripcionController::class, 'mostrarPaginaCondicionesinscripcion'])->name('condiciones_inscripcion');

Route::get('/semblanza', [SemblanzaController::class, 'mostrarPaginaSemblanza'])->name('semblanza');

Route::get('/galeria_eventos', [GaleriaEventosController::class, 'mostrarPaginaGaleriaEventos'])->name('galeria_eventos');

Route::get('/anuncios', [AnunciosController::class, 'mostrarPaginaAnuncios'])->name('anuncios');



//RUTA DEL LOGIN
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//RUTA PROTEGIDAS (con autenticación)

Route::middleware(['auth'])->group(
    function () {
        Route::get('/p/indexed', [IndexedController::class, 'mostrarPaginaIndexed'])->name('p.indexed');
        Route::post('/p/indexed', [IndexedController::class, 'guardarindexed'])->name('guardar.indexed');
    }
);

Route::middleware(['auth'])->group(
    function () {
        Route::get('/p/calendarioed', [CalendarioedController::class, 'mostrarPaginaCalendarioed'])->name('p.calendarioed');
        Route::put('/p/calendarioed', [CalendarioedController::class, 'guardarCalendarioEd'])->name('guardar.imagenCalendarioed');
    }
);

Route::middleware(['auth'])->group(
    function () {
        Route::get('/p/condiciones_inscripcioned', [CondicionesInscripcionedController::class, 'mostrarPaginaCondicionesinscripcioned'])->name('p.condiciones_inscripcioned');
        Route::post('/p/condiciones_inscripcioned', [CondicionesInscripcionedController::class, 'guardarCondicionesinscripcioned'])->name('guardar.condicionesinscripcioned');
    }
);

Route::middleware(['auth'])->group(
    function () {
        Route::get('/p/semblanzaed', [SemblanzaedController::class, 'mostrarPaginaSemblanzaed'])->name('p.semblanzaed');
        Route::post('/p/semblanzaed', [SemblanzaedController::class, 'guardarsemblanzaed'])->name('guardar.semblanzaed');
    }
);

Route::middleware(['auth'])->group(
    function () {
        Route::get('/p/reglamentoed', [ReglamentoedController::class, 'mostrarPaginaReglamentoEd'])->name('p.reglamentoed');
        Route::post('/p/reglamentoed', [ReglamentoedController::class, 'guardarReglamentoed'])->name('guardar.reglamentoed');
    }
);

Route::middleware(['auth'])->group(
    function () {

        Route::get('/p/galeria_eventosed', [GaleriaEventosEDController::class, 'mostrarPaginaGaleriaEventosEd'])->name('p.galeria_eventosed');
        Route::post('/p/galeria_eventosed', [GaleriaEventosEDController::class, 'guardarGaleriaEventosEd'])->name('guardar.galeriaEventosEd');
        Route::delete('/p/galeria_eventosed/{id}', [GaleriaEventosEDController::class, 'eliminarGaleriaEventosEd'])->name('eliminar.galeria_eventosed');
    }   
);

Route::middleware(['auth'])->group(
    function () {
        Route::get('/p/anunciosed', [AnunciosedController::class, 'mostrarPaginaAnunciosEd'])->name('p.anunciosed');
        Route::post('/p/anunciosed', [AnunciosedController::class, 'agregarAnuncios'])->name('agregar.anunciosed');
        Route::delete('/p/eliminaranunciosed/{indice}', [AnunciosedController::class, 'eliminarAnuncios'])->name('eliminar.anunciosed');
    }
);

Route::middleware(['auth'])->group(
    function () {

        Route::get('/p/cambiarpassword', [AuthController::class, 'mostrarPaginaCambioContraseña'])->name('p.cambiopassword');
        Route::post('/p/cambiarpassword', [AuthController::class, 'cambiarpassword'])->name('update.password');
    }   
);


// Route::middleware(['auth'])->group(
//     function () {

//         //ADMIN
//         // Mostrar el formulario de creación
//         Route::get('/p/crear_admin', [CrearAdminController::class, 'create'])->name('crear.admin');
//         // Guardar al Admin
//         Route::post('/p/crear_admin', [CrearAdminController::class, 'save'])->name('crear.admin.save');
//         // Vista de admin
//     }
// );
