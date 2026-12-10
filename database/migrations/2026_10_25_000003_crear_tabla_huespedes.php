<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('huespedes', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombres');
            $tabla->string('apellido_paterno')->nullable();
            $tabla->string('apellido_materno')->nullable();
            $tabla->string('documento')->unique();
            $tabla->string('celular')->nullable();
            $tabla->string('correo')->nullable();
            $tabla->date('fecha_nacimiento')->nullable();
            $tabla->string('nacionalidad')->nullable();
            $tabla->string('tipo')->default('nuevo');
            $tabla->text('preferencias')->nullable();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('huespedes');
    }
};
