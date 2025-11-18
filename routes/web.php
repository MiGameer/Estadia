<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrearAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CtrAnuncios;
use App\Http\Controllers\IndexedController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (sin autenticación)
|--------------------------------------------------------------------------
*/

/// Rutas públicas

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/index', function () {
    return view('index');
})->name('index');

Route::get('/ubicacion', function () {
    return view('ubicacion');
});

Route::get('/calendario', function () {
    return view('calendario');
});

Route::get('/reglamento', function () {
    return view('reglamento');
});

Route::get('/condiciones_inscripcion', function () {
    return view('condiciones_inscripcion');
});

Route::get('/semblanza', function () {
    return view('semblanza');
});

Route::get('/galeria_eventos', function () {
    return view('galeria_eventos');
});

Route::get('/anuncios', function () {
    return view('anuncios');
});

// Autenticación
Route::get('/login', [AuthController::class,'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');


//-------------------------------------------------------------------------------------------

// Rutas privadas

Route::get('/indexed',[IndexedController::class,'indexed'])->name('indexed');
Route::get('/anuncios-ed',[CtrAnuncios::class,'mostrarPaginaAnuncios'])->name('anuncios-ed');

//-------------------------------------------------------------------------------------------


// Rutas protegidas para inicio de sesion
Route::middleware(['auth'])->group(function(){
    Route::get('/indexed', function() {
        return view('indexed');
    });
    
    
   //ADMIN
    // Mostrar el formulario de creación
    Route::get('/crear_admin', [CrearAdminController::class, 'create'])->name('crear.admin');

    // Guardar al Admin
    Route::post('/crear_admin', [CrearAdminController::class, 'store'])->name('crear.admin.store');


}); 

 

//-------------------------------------------------------------------------------------------

//LOGIN
// Mostrar el formulario de login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Manejar el login
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Rutas de administración
Route::prefix('crear_admin')->middleware('auth:admin')->group(function () {
    
    // Nombres de rutas deben ser descriptivos y únicos
    Route::get('/content', [IndexedController::class, 'showAdminContent'])->name('admin.content');
    Route::post('/content/update', [IndexedController::class, 'updateContent'])->name('admin.content.update');
    Route::post('/content/element/add', [IndexedController::class, 'addElement'])->name('admin.element.add');

    // El parámetro debe llamarse igual que en el método del controlador
    Route::delete('/content/element/delete/{admi_content}', [IndexedController::class, 'deleteElement'])->name('admin.element.delete');

    // Rutas de administración
    Route::middleware(['auth:admin'])->prefix('admin')->group(function() {
    Route::get('/content', [IndexedController::class, 'showAdminContent'])
    ->name('admin_content');
            
    Route::post('/content/update', [IndexedController::class, 'updateContent'])
    ->name('admin.content.update');

    });

});


