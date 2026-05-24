<?php
use App\Http\Controllers\HospitalizacionesController;
use App\Http\Controllers\PacientesController;
use App\Http\Controllers\SalasController;
use App\Http\Controllers\TiposDiagnosticoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('inicio');
Route::get('/hospitalizaciones', function () {
    return redirect()->route('hospitalizaciones.index');
});
Route::resource('hospitalizaciones',HospitalizacionesController::class)->parameters(['hospitalizaciones' => 'hospitalizacion']);

Route::get('/pacientes', function () {
    return redirect()->route('pacientes.index');
});
Route::resource('pacientes',PacientesController::class);

Route::get('/salas', function () {
    return redirect()->route('salas.index');
});
Route::resource('salas',SalasController::class);

Route::get('/tiposdiagnostico', function () {
    return redirect()->route('tiposdiagnostico.index');
});
Route::resource('tiposdiagnostico',TiposDiagnosticoController::class)->parameters(['tiposdiagnostico' => 'tipodiagnostico']);