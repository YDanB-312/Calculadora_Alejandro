<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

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
    return view('calculadora');
});

Route::post('suma', [OperacionesController::class, 'formulario_operaciones']);
Route::post('resta', [OperacionesController::class, 'formulario_operaciones']);
Route::post('multiplicacion', [OperacionesController::class, 'formulario_operaciones']);
Route::post('division', [OperacionesController::class, 'formulario_operaciones']);
Route::post('cuadratica', [OperacionesController::class, 'formulario_operaciones']);