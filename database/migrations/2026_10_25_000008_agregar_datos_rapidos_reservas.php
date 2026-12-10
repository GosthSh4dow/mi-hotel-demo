<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservas', function (Blueprint $tabla) {
            $tabla->time('hora_ingreso')->nullable()->after('fecha_salida');
            $tabla->time('hora_salida')->nullable()->after('hora_ingreso');
            $tabla->string('garantia_tipo')->default('ninguna')->after('hora_salida');
            $tabla->decimal('garantia_monto', 10, 2)->default(0)->after('garantia_tipo');
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $tabla) {
            $tabla->dropColumn(['hora_ingreso', 'hora_salida', 'garantia_tipo', 'garantia_monto']);
        });
    }
};
