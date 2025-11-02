<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\Admin\ReporteController as AdminReporteController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Grupo admin protegido (ajustado a controllers existentes)
Route::middleware(['auth.usuario'])->prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Administración (recursos protegidos)
    Route::resource('usuario', 'UsuarioController')->names('usuario');
    Route::resource('empleado', 'EmpleadoController')->names('empleado');
    Route::get('empleado/export/csv', 'EmpleadoController@exportCsv')->name('empleado.export.csv');
    Route::get('empleado/carnets/pdf', 'EmpleadoController@carnetsPdf')->name('empleado.carnets.pdf');

    // Reportes: Asistencias (listado y exportaciones)
    Route::get('reportes/asistencias', [AdminReporteController::class, 'asistencias'])->name('admin.reportes.asistencias');
    Route::get('reportes/asistencias/pdf', [AdminReporteController::class, 'asistenciasPdf'])->name('admin.reportes.asistencias.pdf');
    Route::get('reportes/asistencias/csv', [AdminReporteController::class, 'asistenciasCsv'])->name('admin.reportes.asistencias.csv');

});

// Rutas públicas: interfaz de marcación de asistencia en la raíz
Route::get('/', [AsistenciaController::class, 'index'])->name('asistencia.index');
Route::post('/asistencia', [AsistenciaController::class, 'store'])->name('asistencia.store');

// Rutas de autenticación (login/logout), accesibles en /login
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');


