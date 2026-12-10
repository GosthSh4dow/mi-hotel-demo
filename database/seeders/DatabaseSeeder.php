<?php

namespace Database\Seeders;

use App\Models\Caja;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\MovimientoCaja;
use App\Models\Pago;
use App\Models\Piso;
use App\Models\Reserva;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios de prueba (todos clave: hotel123).
        $usuariosDemo = [
            ['nombre' => 'Sofía', 'apellido' => 'Mendoza', 'correo' => 'sofia@hotel.com', 'usuario' => 'admin', 'clave' => 'hotel123', 'rol' => 'administrador', 'estado' => 'activo'],
            ['nombre' => 'Diego', 'apellido' => 'Flores', 'correo' => 'diego@hotel.com', 'usuario' => 'supervisor', 'clave' => 'hotel123', 'rol' => 'administrador', 'estado' => 'activo'],
            ['nombre' => 'Luis', 'apellido' => 'Paredes', 'correo' => 'luis@hotel.com', 'usuario' => 'recepcion', 'clave' => 'hotel123', 'rol' => 'recepcion', 'estado' => 'activo'],
            ['nombre' => 'María', 'apellido' => 'Torres', 'correo' => 'maria@hotel.com', 'usuario' => 'maria', 'clave' => 'hotel123', 'rol' => 'recepcion', 'estado' => 'activo'],
            ['nombre' => 'Carlos', 'apellido' => 'Quispe', 'correo' => 'carlos@hotel.com', 'usuario' => 'noche', 'clave' => 'hotel123', 'rol' => 'recepcion', 'estado' => 'activo'],
        ];
        foreach ($usuariosDemo as $u) {
            Usuario::firstOrCreate(['usuario' => $u['usuario']], $u);
        }

        $piso3 = Piso::firstOrCreate(['nombre' => 'Piso 3'], ['descripcion' => 'Clásicas y suite']);
        $piso4 = Piso::firstOrCreate(['nombre' => 'Piso 4'], ['descripcion' => 'Deluxe y suites']);
        $piso5 = Piso::firstOrCreate(['nombre' => 'Piso 5'], ['descripcion' => 'Suites']);
        $porPiso = ['3' => $piso3->id, '4' => $piso4->id, '5' => $piso5->id];

        $habitaciones = [
            ['301', 'Piso 3', 'doble', 165, 'ocupada', 'privado', 2],
            ['302', 'Piso 3', 'triple', 220, 'disponible', 'privado', 3],
            ['303', 'Piso 3', 'individual', 110, 'limpieza', 'compartido', 1],
            ['304', 'Piso 3', 'doble', 170, 'disponible', 'compartido', 2],
            ['305', 'Piso 3', 'doble', 175, 'disponible', 'privado', 2],
            ['306', 'Piso 3', 'suite', 390, 'disponible', 'privado', 4],
            ['401', 'Piso 4', 'doble', 180, 'disponible', 'privado', 2],
            ['402', 'Piso 4', 'doble', 180, 'ocupada', 'privado', 2],
            ['403', 'Piso 4', 'individual', 120, 'limpieza', 'compartido', 1],
            ['404', 'Piso 4', 'doble', 185, 'disponible', 'privado', 2],
            ['405', 'Piso 4', 'triple', 230, 'mantenimiento', 'compartido', 3],
            ['406', 'Piso 4', 'suite', 420, 'limpieza', 'privado', 4],
            ['501', 'Piso 5', 'suite', 460, 'ocupada', 'privado', 4],
            ['502', 'Piso 5', 'suite', 440, 'disponible', 'privado', 4],
            ['503', 'Piso 5', 'doble', 210, 'disponible', 'privado', 2],
            ['504', 'Piso 5', 'doble', 210, 'ocupada', 'privado', 2],
        ];

        $mapa = [];
        foreach ($habitaciones as [$numero, $piso, $tipo, $precio, $estado, $bano, $capacidad]) {
            $mapa[$numero] = Habitacion::create([
                'numero' => $numero, 'piso_id' => $porPiso[substr($numero, 0, 1)] ?? $piso3->id, 'tipo' => $tipo,
                'precio' => $precio, 'estado' => $estado, 'bano' => $bano,
                'capacidad' => $capacidad, 'tv' => true, 'wifi' => true, 'aire' => true,
            ]);
        }

        $isabella = Huesped::create(['nombres' => 'Isabella', 'apellido_paterno' => 'Fernández', 'documento' => '1234567', 'celular' => '70123456', 'tipo' => 'frecuente', 'preferencias' => 'Piso alto, almohada firme']);
        $james = Huesped::create(['nombres' => 'James', 'apellido_paterno' => 'Whitmore', 'documento' => '7654321', 'celular' => '70234567', 'tipo' => 'empresa']);
        $chen = Huesped::create(['nombres' => 'Chen', 'apellido_paterno' => 'Wei', 'documento' => '1122334', 'celular' => '70345678', 'tipo' => 'nuevo']);
        $lucas = Huesped::create(['nombres' => 'Lucas', 'apellido_paterno' => 'Meyer', 'documento' => '4455667', 'celular' => '70456789', 'tipo' => 'nuevo']);
        $sofia = Huesped::create(['nombres' => 'Sofía', 'apellido_paterno' => 'Herrera', 'documento' => '7788990', 'celular' => '70567890', 'tipo' => 'frecuente']);
        $amara = Huesped::create(['nombres' => 'Amara', 'apellido_paterno' => 'Diallo', 'documento' => '9988776', 'celular' => '70678901', 'tipo' => 'frecuente', 'preferencias' => 'Aniversario']);

        $hoy = today();
        $r1 = Reserva::create(['codigo' => 'AUR-1001', 'huesped_id' => $isabella->id, 'habitacion_id' => $mapa['501']->id, 'fecha_ingreso' => $hoy, 'fecha_salida' => $hoy->copy()->addDays(3), 'personas' => 2, 'total' => 1380, 'estado' => 'en_curso']);
        $r2 = Reserva::create(['codigo' => 'AUR-1002', 'huesped_id' => $james->id, 'habitacion_id' => $mapa['402']->id, 'fecha_ingreso' => $hoy, 'fecha_salida' => $hoy->copy()->addDays(2), 'personas' => 2, 'total' => 360, 'estado' => 'confirmada']);
        $r3 = Reserva::create(['codigo' => 'AUR-1003', 'huesped_id' => $lucas->id, 'habitacion_id' => $mapa['301']->id, 'fecha_ingreso' => $hoy->copy()->subDays(2), 'fecha_salida' => $hoy, 'personas' => 2, 'total' => 330, 'estado' => 'en_curso']);
        $r4 = Reserva::create(['codigo' => 'AUR-1004', 'huesped_id' => $sofia->id, 'habitacion_id' => $mapa['404']->id, 'fecha_ingreso' => $hoy->copy()->subDays(6), 'fecha_salida' => $hoy->copy()->subDays(3), 'personas' => 2, 'total' => 555, 'estado' => 'finalizada']);
        $r5 = Reserva::create(['codigo' => 'AUR-1005', 'huesped_id' => $amara->id, 'habitacion_id' => $mapa['504']->id, 'fecha_ingreso' => $hoy->copy()->subDay(), 'fecha_salida' => $hoy->copy()->addDays(2), 'personas' => 2, 'total' => 630, 'estado' => 'en_curso']);
        Reserva::create(['codigo' => 'AUR-1006', 'huesped_id' => $chen->id, 'habitacion_id' => $mapa['305']->id, 'fecha_ingreso' => $hoy->copy()->subDays(5), 'fecha_salida' => $hoy->copy()->subDays(4), 'personas' => 1, 'total' => 175, 'estado' => 'finalizada']);

        Pago::create(['reserva_id' => $r1->id, 'forma_pago' => 'tarjeta', 'monto' => 680, 'detalle' => 'anticipo', 'fecha_pago' => $hoy, 'estado' => 'pagado']);
        Pago::create(['reserva_id' => $r2->id, 'forma_pago' => 'efectivo', 'monto' => 360, 'detalle' => 'total', 'fecha_pago' => $hoy, 'estado' => 'pagado']);
        Pago::create(['reserva_id' => $r4->id, 'forma_pago' => 'transferencia', 'monto' => 555, 'detalle' => 'total', 'fecha_pago' => $hoy->copy()->subDays(3), 'estado' => 'pagado']);
        Pago::create(['reserva_id' => $r5->id, 'forma_pago' => 'efectivo', 'monto' => 300, 'detalle' => 'anticipo', 'fecha_pago' => $hoy, 'estado' => 'pagado']);

        // Caja demo cerrada (hoy): deja contabilidad visible en Reportes.
        // Ingresos 730 (500 efectivo + 230 transferencia ligada a pago), egresos 120.
        $admin = Usuario::where('usuario', 'admin')->first();
        $demo = Caja::create([
            'usuario_apertura_id' => $admin->id,
            'usuario_cierre_id' => $admin->id,
            'monto_apertura' => 200,
            'monto_sistema' => 580,
            'monto_cierre' => 580,
            'diferencia' => 0,
            'estado' => 'cerrada',
            'abierta_en' => $hoy->copy()->setTime(8, 0),
            'cerrada_en' => $hoy->copy()->setTime(12, 0),
            'observaciones' => 'Turno mañana (demo)',
        ]);
        $pagoDemo = Pago::create(['reserva_id' => $r5->id, 'forma_pago' => 'transferencia', 'monto' => 230, 'detalle' => 'anticipo saldo', 'fecha_pago' => $hoy, 'estado' => 'pagado']);
        $movs = [
            ['tipo' => 'ingreso', 'metodo' => 'efectivo', 'monto' => 500, 'concepto' => 'Cobro hab. 502 (demo)', 'hora' => [9, 15], 'pago_id' => null],
            ['tipo' => 'egreso', 'metodo' => 'efectivo', 'monto' => 120, 'concepto' => 'Compra limpieza (demo)', 'hora' => [10, 5], 'pago_id' => null],
            ['tipo' => 'ingreso', 'metodo' => 'transferencia', 'monto' => 230, 'concepto' => 'Anticipo reserva AUR-1005 (demo)', 'hora' => [11, 30], 'pago_id' => $pagoDemo->id],
        ];
        foreach ($movs as $m) {
            $mov = $demo->movimientos()->create([
                'usuario_id' => $admin->id,
                'tipo' => $m['tipo'],
                'metodo' => $m['metodo'],
                'monto' => $m['monto'],
                'concepto' => $m['concepto'],
                'pago_id' => $m['pago_id'],
            ]);
            $mov->created_at = $hoy->copy()->setTime($m['hora'][0], $m['hora'][1]);
            $mov->save();
        }
    }
}
