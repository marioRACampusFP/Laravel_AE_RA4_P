<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoControllerMRA;
use App\Http\Controllers\EstadisticasControllerMRA;


Route::get('/', function () {
    return view('welcome');
});


Route::prefix('videojuegos')->group(function () {

    //Listado de todos los videojuegos
    Route::get('/', [VideojuegoControllerMRA::class, 'index']);

    //Filtrar por plataforma (¡debe ir ANTES de /{id}!)
    Route::get('/plataformas', [VideojuegoControllerMRA::class, 'plataformas']);

    //Ver un videojuego concreto por ID
    Route::get('/{id}', [VideojuegoControllerMRA::class, 'show']);
});

//Ruta de estadisticas
Route::get('/estadisticas', EstadisticasControllerMRA::class)
    ->middleware('auth')
    ->name('estadisticas'); 

Route::get('/login', function () {
    return 'Pagina de inicio de sesión';
})->name('login');