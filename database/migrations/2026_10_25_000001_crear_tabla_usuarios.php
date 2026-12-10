<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre');
            $tabla->string('apellido')->nullable();
            $tabla->string('correo')->unique();
            $tabla->string('usuario')->unique();
            $tabla->string('clave');
            $tabla->string('rol')->default('recepcion');
            $tabla->string('estado')->default('activo');
            $tabla->rememberToken();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
