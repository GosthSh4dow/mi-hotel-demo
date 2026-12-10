<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_caja', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('caja_id')->constrained('cajas')->cascadeOnDelete();
            $tabla->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $tabla->foreignId('pago_id')->nullable()->constrained('pagos')->nullOnDelete();
            $tabla->string('tipo')->default('ingreso');
            $tabla->string('metodo')->default('efectivo');
            $tabla->decimal('monto', 10, 2)->default(0);
            $tabla->string('concepto');
            $tabla->string('referencia')->nullable();
            $tabla->timestamps();
            $tabla->index(['caja_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_caja');
    }
};
