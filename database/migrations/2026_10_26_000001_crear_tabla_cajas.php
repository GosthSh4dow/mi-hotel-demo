<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cajas', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('usuario_apertura_id')->constrained('usuarios');
            $tabla->foreignId('usuario_cierre_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $tabla->decimal('monto_apertura', 10, 2)->default(0);
            $tabla->decimal('monto_sistema', 10, 2)->nullable();
            $tabla->decimal('monto_cierre', 10, 2)->nullable();
            $tabla->decimal('diferencia', 10, 2)->nullable();
            $tabla->string('estado')->default('abierta');
            $tabla->dateTime('abierta_en');
            $tabla->dateTime('cerrada_en')->nullable();
            $tabla->string('observaciones')->nullable();
            $tabla->timestamps();
            $tabla->index(['estado', 'abierta_en']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cajas');
    }
};
