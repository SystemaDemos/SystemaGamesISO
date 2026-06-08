<?php

use App\Http\Controllers\JuegoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (PÁGINA PRINCIPAL)
|--------------------------------------------------------------------------
*/

// Ruta para el Index (Carga los juegos recientes)
Route::get('/', [JuegoController::class, 'index'])->name('pagina.index');

// Ruta para el Detalle del Juego
Route::get('/juego/{juego}', [JuegoController::class, 'show'])->name('pagina.detalle');

// Ruta para la biblioteca completa de juegos
Route::get('/biblioteca', [JuegoController::class, 'biblioteca'])->name('pagina.biblioteca');

// Rutas para los requisitos de los juegos
Route::get('/requisitos/{categoria?}', [JuegoController::class, 'requisitos'])->name('pagina.requisitos');

// Ruta para filtrar por géneros
Route::get('/categorias/{genero}', [JuegoController::class, 'categorias'])->name('pagina.categorias');

// Ruta para ir a FAQ
Route::get('/faq', [JuegoController::class, 'faq'])->name('pagina.faq');

// Rutas para el Sistema de Sugerencias vía WhatsApp
Route::get('/sugerir-juego', [JuegoController::class, 'formularioSugerir'])->name('sugerir.formulario');
Route::post('/sugerir-juego', [JuegoController::class, 'enviarSugerencia'])->name('sugerir.enviar');

/*
|--------------------------------------------------------------------------
| RUTAS ADMINISTRATIVAS (GESTIÓN Y PANEL DE CONTROL UNIFICADOS)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('juegos.')->group(function () {

    // 1. Panel de Control Principal (Cambiado a 'inicio' para que coincida con tu header)
    Route::get('/', [PanelController::class, 'index'])->name('inicio');

    // 2. Acciones de Mantenimiento del Panel
    Route::post('/mantenimiento/purgar', [PanelController::class, 'purgarCache'])->name('purgar');
    Route::post('/mantenimiento/respaldar', [PanelController::class, 'respaldarBaseDatos'])->name('respaldar');
    Route::get('/mantenimiento/logs', [PanelController::class, 'verLogs'])->name('logs');

    // 3. Vistas estáticas o rutas sin parámetros fijas
    Route::view('/agregar-juego', 'admin.agregar_juego')->name('agregar');
    Route::get('/api/buscar-juego', [JuegoController::class, 'buscarJuegoApi'])->name('api.buscar');
    Route::get('/inventario-juego', [JuegoController::class, 'inventario'])->name('inventario');
    Route::get('/ajustes', [JuegoController::class, 'ajustes'])->name('ajustes');
    Route::post('/ajustes/guardar', [JuegoController::class, 'guardarEnlaces'])->name('ajustes.guardar');

    // 4. Procesos y rutas con parámetros (SIEMPRE AL FINAL)
    Route::post('/guardar', [JuegoController::class, 'store'])->name('store');
    Route::get('/{id}/editar', [JuegoController::class, 'editar'])->name('editar');
    Route::put('/{id}/actualizar', [JuegoController::class, 'actualizar'])->name('actualizar');
    Route::delete('/{id}', [JuegoController::class, 'eliminar'])->name('eliminar');
});
