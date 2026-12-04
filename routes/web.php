<?php

use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EspecialidadeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PedidoConsultaController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/especialidades', [EspecialidadeController::class, 'index'])->name('especialidades.index');
Route::get('/especialidades/{especialidade}', [EspecialidadeController::class, 'show'])->name('especialidades.show');
Route::get('/equipa', [VeterinarioController::class, 'index'])->name('veterinarios.index');
Route::get('/equipa/{veterinario}', [VeterinarioController::class, 'show'])->name('veterinarios.show');
Route::get('/contactos', [ContactoController::class, 'index'])->name('contactos.index');
Route::post('/contactos', [ContactoController::class, 'send'])->middleware('throttle:5,1')->name('contactos.send');
Route::middleware('auth')->prefix('area')->name('area.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('marcar-consulta', [PedidoConsultaController::class, 'create'])->name('consultas.create');
    Route::post('marcar-consulta', [PedidoConsultaController::class, 'store'])->middleware('throttle:5,1')->name('consultas.store');
    Route::get('meus-pedidos', [PedidoConsultaController::class, 'myRequests'])->name('consultas.mine');
    Route::patch('meus-pedidos/{pedidoConsulta}/cancelar', [PedidoConsultaController::class, 'cancelMine'])->name('consultas.cancel-mine');
    Route::middleware('admin')->group(function () {
        Route::resource('especialidades', EspecialidadeController::class)->except(['index', 'show']);
        Route::resource('veterinarios', VeterinarioController::class)->except(['index', 'show']);
        Route::get('consultas', [PedidoConsultaController::class, 'index'])->name('consultas.index');
        Route::patch('consultas/{pedidoConsulta}', [PedidoConsultaController::class, 'updateStatus'])->name('consultas.update-status');
        Route::delete('consultas/{pedidoConsulta}', [PedidoConsultaController::class, 'destroy'])->name('consultas.destroy');
    });
});

require __DIR__.'/auth.php';
