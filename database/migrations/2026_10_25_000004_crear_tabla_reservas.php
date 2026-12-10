<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('codigo')->unique();
            $tabla->foreignId('huesped_id')->constrained('huespedes')->cascadeOnDelete();
            $tabla->foreignId('habitacion_id')->constrained('habitaciones')->cascadeOnDelete();
            $tabla->date('fecha_ingreso');
            $tabla->date('fecha_salida');
            $tabla->integer('personas')->default(1);
            $tabla->decimal('total', 10, 2)->default(0);
            $tabla->string('estado')->default('pendiente');
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
