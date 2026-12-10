<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\HuespedController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PisoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\RespaldoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/entrar', [AuthController::class, 'mostrarEntrar'])->name('entrar');
Route::post('/entrar', [AuthController::class, 'entrar'])->middleware('throttle:10,1')->name('entrar.enviar');

Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthController::class, 'salir'])->name('salir');
    Route::get('/', [DashboardController::class, 'inicio'])->name('tablero');

    Route::middleware('admin')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'indice'])->name('usuarios.indice');
        Route::get('/usuarios/crear', [UsuarioController::class, 'crear'])->name('usuarios.crear');
        Route::post('/usuarios', [UsuarioController::class, 'guardar'])->name('usuarios.guardar');
        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'editar'])->name('usuarios.editar');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'actualizar'])->name('usuarios.actualizar');
        // Demo: sin eliminar (bloqueado por BloquearEliminacionDemo).
        Route::get('/pisos/crear', [PisoController::class, 'crear'])->name('pisos.crear');
        Route::post('/pisos', [PisoController::class, 'guardar'])->name('pisos.guardar');
        Route::get('/pisos/{piso}/editar', [PisoController::class, 'editar'])->name('pisos.editar');
        Route::put('/pisos/{piso}', [PisoController::class, 'actualizar'])->name('pisos.actualizar');
        // Demo: sin eliminar.
        Route::get('/respaldos', [RespaldoController::class, 'indice'])->name('respaldos.indice');
        Route::post('/respaldos', [RespaldoController::class, 'crear'])->name('respaldos.crear');
        Route::get('/respaldos/descarga', [RespaldoController::class, 'descargaDirecta'])->name('respaldos.descarga');
        Route::post('/respaldos/restaurar', [RespaldoController::class, 'restaurar'])->name('respaldos.restaurar');
        Route::get('/respaldos/{archivo}', [RespaldoController::class, 'descargar'])->name('respaldos.descargar');
        // Demo: sin eliminar respaldos.
    });

    Route::get('/huespedes/buscar', [HuespedController::class, 'buscar'])->name('huespedes.buscar');
    Route::get('/huespedes', [HuespedController::class, 'indice'])->name('huespedes.indice');
    Route::get('/huespedes/crear', [HuespedController::class, 'crear'])->name('huespedes.crear');
    Route::post('/huespedes', [HuespedController::class, 'guardar'])->name('huespedes.guardar');
    Route::get('/huespedes/{huesped}/editar', [HuespedController::class, 'editar'])->name('huespedes.editar');
    Route::put('/huespedes/{huesped}', [HuespedController::class, 'actualizar'])->name('huespedes.actualizar');
    // Demo: sin eliminar.

    Route::get('/habitaciones', [HabitacionController::class, 'indice'])->name('habitaciones.indice');
    Route::get('/habitaciones/crear', [HabitacionController::class, 'crear'])->name('habitaciones.crear');
    Route::post('/habitaciones', [HabitacionController::class, 'guardar'])->name('habitaciones.guardar');
    Route::get('/habitaciones/{habitacion}/editar', [HabitacionController::class, 'editar'])->name('habitaciones.editar');
    Route::put('/habitaciones/{habitacion}', [HabitacionController::class, 'actualizar'])->name('habitaciones.actualizar');
    // Demo: sin eliminar.

    Route::get('/pisos', [PisoController::class, 'indice'])->name('pisos.indice');

    Route::get('/reservas/ocupar', [ReservaController::class, 'ocupar'])->name('reservas.ocupar');
    Route::post('/reservas/ocupar', [ReservaController::class, 'guardarOcupacion'])->name('reservas.ocupar.guardar');
    Route::post('/reservas/ocupar-rapida', [ReservaController::class, 'ocuparRapida'])->name('reservas.ocupar.rapida');
    Route::get('/reservas/salidas', [ReservaController::class, 'salidas'])->name('reservas.salidas');
    Route::get('/reservas', [ReservaController::class, 'indice'])->name('reservas.indice');
    Route::get('/reservas/crear', [ReservaController::class, 'crear'])->name('reservas.crear');
    Route::post('/reservas', [ReservaController::class, 'guardar'])->name('reservas.guardar');
    Route::get('/reservas/{reserva}', [ReservaController::class, 'mostrar'])->name('reservas.mostrar');
    Route::get('/reservas/{reserva}/editar', [ReservaController::class, 'editar'])->name('reservas.editar');
    Route::put('/reservas/{reserva}', [ReservaController::class, 'actualizar'])->name('reservas.actualizar');
    // Demo: sin eliminar.
    Route::post('/reservas/{reserva}/checkin', [ReservaController::class, 'checkin'])->name('reservas.checkin');
    Route::post('/reservas/{reserva}/checkout', [ReservaController::class, 'checkout'])->name('reservas.checkout');
    Route::post('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])->name('reservas.cancelar');

    Route::get('/cajas', [CajaController::class, 'indice'])->name('cajas.indice');
    Route::post('/cajas/abrir', [CajaController::class, 'abrir'])->name('cajas.abrir');
    Route::get('/cajas/reportes', [CajaController::class, 'reporte'])->name('cajas.reportes');
    Route::get('/cajas/reportes/pdf', [CajaController::class, 'pdfReporte'])->name('cajas.reportes.pdf');
    Route::get('/cajas/reportes/excel', [CajaController::class, 'excelReporte'])->name('cajas.reportes.excel');
    Route::post('/cajas/{caja}/movimientos', [CajaController::class, 'guardarMovimiento'])->name('cajas.movimientos.guardar');
    Route::get('/cajas/{caja}', [CajaController::class, 'mostrar'])->name('cajas.mostrar');
    Route::post('/cajas/{caja}/cerrar', [CajaController::class, 'cerrar'])->name('cajas.cerrar');

    Route::get('/pagos', [PagoController::class, 'indice'])->name('pagos.indice');
    Route::get('/pagos/crear', [PagoController::class, 'crear'])->name('pagos.crear');
    Route::post('/pagos', [PagoController::class, 'guardar'])->name('pagos.guardar');
    Route::get('/pagos/{pago}/comprobante', [PagoController::class, 'comprobante'])->name('pagos.comprobante');
    Route::get('/pagos/{pago}/pdf', [PagoController::class, 'pdf'])->name('pagos.pdf');

    Route::get('/reportes', [ReporteController::class, 'general'])->name('reportes.general');
    Route::get('/reportes/pdf', [ReporteController::class, 'pdfGeneral'])->name('reportes.general.pdf');
    Route::get('/reportes/excel', [ReporteController::class, 'excelGeneral'])->name('reportes.general.excel');
    Route::get('/reportes/ocupacion', [ReporteController::class, 'ocupacion'])->name('reportes.ocupacion');
    Route::get('/reportes/ingresos', [ReporteController::class, 'ingresos'])->name('reportes.ingresos');
    Route::get('/reportes/ocupacion/pdf', [ReporteController::class, 'pdfOcupacion'])->name('reportes.ocupacion.pdf');
    Route::get('/reportes/ingresos/pdf', [ReporteController::class, 'pdfIngresos'])->name('reportes.ingresos.pdf');
});
