<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1 reserva -> N habitaciones: tabla detalle
        if (! Schema::hasTable('reserva_habitacion')) {
            Schema::create('reserva_habitacion', function (Blueprint $tabla) {
                $tabla->id();
                $tabla->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
                $tabla->foreignId('habitacion_id')->constrained('habitaciones')->cascadeOnDelete();
                $tabla->integer('personas')->default(1);
                $tabla->decimal('precio_noche', 10, 2)->default(0);
                $tabla->decimal('subtotal', 10, 2)->default(0);
                $tabla->timestamps();
                $tabla->unique(['reserva_id', 'habitacion_id']);
            });
        }

        Schema::table('reservas', function (Blueprint $tabla) {
            if (! Schema::hasColumn('reservas', 'otros')) {
                $tabla->string('otros', 255)->nullable()->after('personas');
            }
        });

        // Garantía se reemplaza por "Otros": se eliminan las columnas viejas
        Schema::table('reservas', function (Blueprint $tabla) {
            $quitar = [];
            if (Schema::hasColumn('reservas', 'garantia_tipo')) {
                $quitar[] = 'garantia_tipo';
            }
            if (Schema::hasColumn('reservas', 'garantia_monto')) {
                $quitar[] = 'garantia_monto';
            }
            if ($quitar !== []) {
                $tabla->dropColumn($quitar);
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $tabla) {
            if (! Schema::hasColumn('reservas', 'garantia_tipo')) {
                $tabla->string('garantia_tipo')->default('ninguna');
            }
            if (! Schema::hasColumn('reservas', 'garantia_monto')) {
                $tabla->decimal('garantia_monto', 10, 2)->default(0);
            }
        });

        Schema::table('reservas', function (Blueprint $tabla) {
            if (Schema::hasColumn('reservas', 'otros')) {
                $tabla->dropColumn('otros');
            }
        });

        Schema::dropIfExists('reserva_habitacion');
    }
};
