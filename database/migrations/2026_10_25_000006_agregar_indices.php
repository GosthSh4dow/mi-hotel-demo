<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservas', function (Blueprint $tabla) {
            $tabla->index(['habitacion_id', 'estado', 'fecha_ingreso', 'fecha_salida'], 'reservas_hab_estado_fechas');
        });
        Schema::table('pagos', function (Blueprint $tabla) {
            $tabla->index(['reserva_id', 'estado', 'fecha_pago'], 'pagos_res_estado_fecha');
        });
        Schema::table('habitaciones', function (Blueprint $tabla) {
            $tabla->index(['estado', 'capacidad', 'bano'], 'habitaciones_disp');
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $tabla) {
            $tabla->dropIndex('reservas_hab_estado_fechas');
        });
        Schema::table('pagos', function (Blueprint $tabla) {
            $tabla->dropIndex('pagos_res_estado_fecha');
        });
        Schema::table('habitaciones', function (Blueprint $tabla) {
            $tabla->dropIndex('habitaciones_disp');
        });
    }
};
