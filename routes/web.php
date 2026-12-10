<?php

use App\Http\Controllers\AccesoController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\Instructor\PanelController;
use App\Http\Controllers\PlataformaController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// Inicio: dashboard del curso
Route::get('/', [DashboardController::class, 'index'])->name('inicio');

// Aprendices
Route::get('/ingresar', [AccesoController::class, 'formulario'])->name('acceso');
Route::post('/ingresar', [AccesoController::class, 'ingresar'])->middleware('throttle:20,1')->name('ingresar');
Route::post('/salir', [AccesoController::class, 'salir'])->name('salir');

Route::middleware('aprendiz')->group(function () {
    Route::get('/plataforma', [PlataformaController::class, 'index'])->name('plataforma');
    Route::post('/entregas', [EntregaController::class, 'guardar'])->middleware('throttle:30,1')->name('entregas.guardar');
    Route::post('/quiz/{dia}', [QuizController::class, 'guardar'])->whereNumber('dia')->name('quiz.guardar');
    Route::get('/certificado', [CertificadoController::class, 'descargar'])->name('certificado');
});

// Instructor
Route::prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/', [PanelController::class, 'formulario'])->name('acceso');
    Route::post('/ingresar', [PanelController::class, 'ingresar'])->middleware('throttle:5,1')->name('ingresar');

    Route::middleware('instructor')->group(function () {
        Route::post('/salir', [PanelController::class, 'salir'])->name('salir');
        Route::get('/panel', [PanelController::class, 'panel'])->name('panel');
        Route::post('/dias', [PanelController::class, 'habilitarDias'])->name('dias');
        Route::get('/aprendices/{aprendiz}', [PanelController::class, 'aprendiz'])->name('aprendiz');
        Route::post('/aprendices/{aprendiz}/quiz/{dia}/reiniciar', [PanelController::class, 'reiniciarQuiz'])->whereNumber('dia')->name('quiz.reiniciar');
        Route::get('/entregas/{entrega}', [PanelController::class, 'verEntrega'])->name('entrega');
        Route::get('/entregas/{entrega}/descargar', [PanelController::class, 'descargarEntrega'])->name('entrega.descargar');
        Route::get('/exportar.csv', [PanelController::class, 'exportarCsv'])->name('exportar');
        Route::get('/entregas.zip', [PanelController::class, 'descargarZip'])->name('zip');
    });
});
