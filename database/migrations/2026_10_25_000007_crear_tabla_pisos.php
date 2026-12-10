<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pisos', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre')->unique();
            $tabla->string('descripcion')->nullable();
            $tabla->timestamps();
        });

        DB::table('pisos')->insert([
            ['nombre' => 'Piso 3', 'descripcion' => 'Clásicas y suite', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Piso 4', 'descripcion' => 'Deluxe y suites', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Piso 5', 'descripcion' => 'Suites', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::table('habitaciones', function (Blueprint $tabla) {
            $tabla->foreignId('piso_id')->nullable()->constrained('pisos')->restrictOnDelete();
        });

        foreach (DB::table('pisos')->get() as $piso) {
            DB::table('habitaciones')->where('piso', $piso->nombre)->update(['piso_id' => $piso->id]);
        }

        Schema::table('habitaciones', function (Blueprint $tabla) {
            $tabla->dropColumn('piso');
        });

        Schema::table('habitaciones', function (Blueprint $tabla) {
            $tabla->index(['estado', 'capacidad', 'bano', 'piso_id'], 'habitaciones_disp_piso');
        });
    }

    public function down(): void
    {
        Schema::table('habitaciones', function (Blueprint $tabla) {
            $tabla->dropIndex('habitaciones_disp_piso');
            $tabla->string('piso')->default('Piso 3');
        });

        foreach (DB::table('pisos')->get() as $piso) {
            DB::table('habitaciones')->where('piso_id', $piso->id)->update(['piso' => $piso->nombre]);
        }

        Schema::table('habitaciones', function (Blueprint $tabla) {
            $tabla->dropForeign(['piso_id']);
            $tabla->dropColumn('piso_id');
        });

        Schema::dropIfExists('pisos');
    }
};
