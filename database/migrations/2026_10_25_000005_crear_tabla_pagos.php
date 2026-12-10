<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
            $tabla->string('forma_pago')->default('efectivo');
            $tabla->decimal('monto', 10, 2)->default(0);
            $tabla->string('detalle')->nullable();
            $tabla->dateTime('fecha_pago')->nullable();
            $tabla->string('estado')->default('pagado');
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
