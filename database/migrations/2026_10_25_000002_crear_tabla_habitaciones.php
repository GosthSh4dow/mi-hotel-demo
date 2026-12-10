<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitaciones', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('numero')->unique();
            $tabla->string('piso')->default('Piso 3');
            $tabla->string('tipo')->default('doble');
            $tabla->decimal('precio', 10, 2)->default(0);
            $tabla->string('estado')->default('disponible');
            $tabla->string('bano')->default('privado');
            $tabla->integer('capacidad')->default(2);
            $tabla->boolean('tv')->default(true);
            $tabla->boolean('wifi')->default(true);
            $tabla->boolean('aire')->default(true);
            $tabla->text('observaciones')->nullable();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};
