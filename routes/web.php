<?php

use App\Http\Controllers\ColorController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\TipoVehiculoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/marca', MarcaController::class)->names('marca')->middleware('auth');
Route::resource('/colores', ColorController::class)->names('colores')->middleware('auth');
Route::resource('/modelos', ModeloController::class)->names('modelos')->middleware('auth');
Route::resource('/tipovehiculo', TipoVehiculoController::class)->names('tipovehiculo')->middleware('auth');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
