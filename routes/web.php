<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\CrearAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\indexController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (sin autenticación)
|--------------------------------------------------------------------------
*/

/// Rutas públicas
Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/index', function () {
    return view('index');
});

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
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



//-------------------------------------------------------------------------------------------

// Rutas públicas
Route::get('/', [indexController::class, 'index'])->name('home');
Route::get('/index', [indexController::class, 'index']);

//-------------------------------------------------------------------------------------------


// Rutas protegidas para inicio de sesion
Route::middleware(['auth'])->group(function(){
    Route::get('/admin_content', function() {
        return view('admin_content');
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
Route::prefix('admin_content')->middleware('auth:admin')->group(function () {
    
    // Nombres de rutas deben ser descriptivos y únicos
    Route::get('/content', [AdminContentController::class, 'showAdminContent'])->name('admin.content');
    Route::post('/content/update', [AdminContentController::class, 'updateContent'])->name('admin.content.update');
    Route::post('/content/element/add', [AdminContentController::class, 'addElement'])->name('admin.element.add');

    // El parámetro debe llamarse igual que en el método del controlador
    Route::delete('/content/element/delete/{admi_content}', [AdminContentController::class, 'deleteElement'])->name('admin.element.delete');

    // Rutas de administración
    Route::middleware(['auth:admin'])->prefix('admin')->group(function() {
    Route::get('/content', [AdminContentController::class, 'showAdminContent'])
    ->name('admin_content');
            
    Route::post('/content/update', [AdminContentController::class, 'updateContent'])
    ->name('admin.content.update');

    });

});


