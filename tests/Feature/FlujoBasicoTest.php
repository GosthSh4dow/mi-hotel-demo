<?php

namespace Tests\Feature;

use App\Models\Caja;
use App\Models\Habitacion;
use App\Models\Piso;
use App\Models\Reserva;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlujoBasicoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_invitado_va_a_entrar()
    {
        $this->get('/')->assertRedirect('/entrar');
        $this->get('/entrar')->assertOk()->assertSee('Entrar');
    }

    public function test_entrar_y_ver_tablero()
    {
        $this->post('/entrar', ['usuario' => 'admin', 'clave' => 'hotel123'])->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Ocupación');
        $this->get('/habitaciones')->assertOk()->assertSee('Piso 4');
        $this->get('/reservas')->assertOk()->assertSee('AUR-1001');
        $this->get('/huespedes?buscar=isabella')->assertOk()->assertSee('Fernández');
    }

    public function test_recepcion_no_entra_a_usuarios()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->get('/usuarios')->assertForbidden();
    }

    public function test_habitacion_reservada_no_sale_disponible()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $habitacion = Habitacion::where('numero', '305')->first();
        $huesped = \App\Models\Huesped::first();

        Reserva::create([
            'codigo' => 'AUR-2000',
            'huesped_id' => $huesped->id,
            'habitacion_id' => $habitacion->id,
            'fecha_ingreso' => today(),
            'fecha_salida' => today()->addDays(2),
            'personas' => 1,
            'total' => 350,
            'estado' => 'confirmada',
        ]);

        $this->get('/reservas/ocupar?personas=1')->assertOk()->assertDontSee('Hab. 305');
        $this->get('/reservas/crear')->assertOk()->assertDontSee('Hab. 305');
        $this->get('/habitaciones')->assertOk()->assertSee('RESERVADA');

        $this->post('/reservas/ocupar-rapida', [
            'habitacion_ids' => [$habitacion->id],
            'huesped_id' => $huesped->id,
            'personas_hab' => [$habitacion->id => 1], 'noches' => '1',
            'hora_ingreso' => '15:00', 'hora_salida' => '11:00',
            'forma_pago' => 'efectivo',
        ])->assertSessionHasErrors('habitacion_ids');
    }

    public function test_checkout_desde_lista_de_salidas()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $habitacion = Habitacion::where('numero', '501')->first();
        $reserva = Reserva::where('habitacion_id', $habitacion->id)->where('estado', 'en_curso')->first();

        $this->get('/reservas/salidas')->assertOk()->assertSee('Hab. 501')->assertSee('Check-out');
        $this->post('/reservas/' . $reserva->id . '/checkout')->assertRedirect('/reservas/salidas');

        $this->assertEquals('finalizada', $reserva->fresh()->estado);
        $this->assertEquals('limpieza', $habitacion->fresh()->estado);
    }

    public function test_ocupar_y_checkout()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $habitacion = Habitacion::where('numero', '401')->first();

        $this->get('/reservas/ocupar?personas=1')->assertOk()->assertSee('Hab. 401')->assertSee('Buscar registrado')->assertSee('Registrar nuevo');

        $this->post('/reservas/ocupar', [
            'documento' => '5550001', 'nombres' => 'Prueba', 'apellido_paterno' => 'Demo',
            'habitacion_id' => $habitacion->id, 'personas' => 1, 'noches' => 2,
        ])->assertRedirect();

        $habitacion->refresh();
        $this->assertEquals('ocupada', $habitacion->estado);
        $reserva = Reserva::where('habitacion_id', $habitacion->id)->latest()->first();
        $this->assertEquals('en_curso', $reserva->estado);
        $this->assertEquals(360, (float) $reserva->total);

        $this->post('/reservas/' . $reserva->id . '/checkout')->assertRedirect();
        $reserva->refresh();
        $habitacion->refresh();
        $this->assertEquals('finalizada', $reserva->estado);
        $this->assertEquals('limpieza', $habitacion->estado);
    }

    public function test_cancelar_y_editar_sin_estado()
    {
        $this->post('/entrar', ['usuario' => 'admin', 'clave' => 'hotel123']);
        $reserva = Reserva::where('estado', 'confirmada')->first();

        $this->put('/reservas/' . $reserva->id, [
            'huesped_id' => $reserva->huesped_id,
            'habitacion_ids' => [$reserva->habitacion_id],
            'personas_hab' => [$reserva->habitacion_id => 2],
            'fecha_ingreso' => $reserva->fecha_ingreso->format('Y-m-d'),
            'fecha_salida' => $reserva->fecha_salida->format('Y-m-d'),
        ])->assertRedirect();
        $this->assertEquals('confirmada', $reserva->fresh()->estado);

        $this->post('/reservas/' . $reserva->id . '/cancelar')->assertRedirect();
        $this->assertEquals('cancelada', $reserva->fresh()->estado);
    }

    public function test_pisos_crud_admin()
    {
        $this->post('/entrar', ['usuario' => 'admin', 'clave' => 'hotel123']);
        $this->get('/pisos')->assertOk()->assertSee('Piso 3');

        $this->post('/pisos', ['nombre' => 'Piso 6', 'descripcion' => 'Nuevo'])->assertRedirect();
        $piso = Piso::where('nombre', 'Piso 6')->first();
        $this->assertNotNull($piso);

        $this->post('/habitaciones', [
            'numero' => '601', 'piso_id' => $piso->id, 'tipo' => 'doble',
            'precio' => 200, 'estado' => 'disponible', 'bano' => 'privado', 'capacidad' => 2,
        ])->assertRedirect();
        $hab = Habitacion::where('numero', '601')->first();
        $this->assertEquals($piso->id, $hab->piso_id);

        // Demo: eliminar está desactivado, las rutas DELETE no existen.
        $this->delete('/pisos/' . $piso->id)->assertStatus(405);
        $this->assertNotNull(Piso::find($piso->id));
        $this->delete('/habitaciones/' . $hab->id)->assertStatus(405);
        $this->assertNotNull(Habitacion::find($hab->id));
    }

    public function test_recepcion_no_crea_pisos()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->get('/pisos')->assertOk();
        $this->post('/pisos', ['nombre' => 'Piso X'])->assertForbidden();
    }

    public function test_buscar_huesped_por_documento()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->getJson('/huespedes/buscar?documento=1234567')->assertOk()->assertJson(['existe' => true]);
        $this->getJson('/huespedes/buscar?documento=0000000')->assertOk()->assertJson(['existe' => false]);
    }

    public function test_buscar_huesped_por_nombre()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->getJson('/huespedes/buscar?q=isabella')->assertOk()->assertJsonCount(1, 'resultados');
    }

    public function test_ocupar_rapida_con_cliente_registrado()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $habitacion = Habitacion::where('numero', '502')->first();
        $huesped = \App\Models\Huesped::where('documento', '1234567')->first();

        $this->post('/reservas/ocupar-rapida', [
            'habitacion_ids' => [$habitacion->id],
            'huesped_id' => $huesped->id,
            'personas_hab' => [$habitacion->id => 1], 'noches' => '1',
            'hora_ingreso' => '14:00', 'hora_salida' => '11:00',
            'forma_pago' => 'efectivo',
        ])->assertRedirect();

        $this->assertEquals('ocupada', $habitacion->fresh()->estado);
        $reserva = Reserva::where('habitacion_id', $habitacion->id)->latest()->first();
        $this->assertEquals($huesped->id, $reserva->huesped_id);
        $this->assertEquals(1, \App\Models\Huesped::where('documento', '1234567')->count());
    }

    public function test_ocupar_rapida_con_garantia_y_qr()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $habitacion = Habitacion::where('numero', '404')->first();

        $this->post('/reservas/ocupar-rapida', [
            'habitacion_ids' => [$habitacion->id],
            'documento' => '9998881', 'nombres' => 'Rapida', 'apellido_paterno' => 'Prueba', 'celular' => '70000001',
            'personas_hab' => [$habitacion->id => 1], 'noches' => 2,
            'hora_ingreso' => '15:00', 'hora_salida' => '11:00',
            'otros' => 'Deja carnet de identidad',
            'cobrar' => '1', 'forma_pago' => 'transferencia', 'pago_monto' => 100, 'referencia' => 'ABC123',
        ])->assertRedirect();

        $habitacion->refresh();
        $this->assertEquals('ocupada', $habitacion->estado);
        $reserva = Reserva::where('habitacion_id', $habitacion->id)->latest()->first();
        $this->assertEquals('en_curso', $reserva->estado);
        $this->assertEquals('Deja carnet de identidad', $reserva->otros);
        $this->assertEquals('15:00:00', substr($reserva->hora_ingreso, -8));
        $pago = \App\Models\Pago::where('reserva_id', $reserva->id)->where('forma_pago', 'transferencia')->first();
        $this->assertNotNull($pago);
        $this->assertStringContainsString('ABC123', $pago->detalle);
    }

    public function test_flujo_contable_de_caja()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->get('/cajas')->assertOk()->assertSee('Abrir caja');

        $this->post('/cajas/abrir', ['monto_apertura' => '100', 'observaciones' => 'Turno mañana'])->assertRedirect('/cajas');
        $caja = Caja::where('estado', 'abierta')->first();
        $this->assertNotNull($caja);
        $this->assertEquals(100, (float) $caja->monto_apertura);
        $this->assertNotNull($caja->usuario_apertura_id);

        $this->post('/cajas/' . $caja->id . '/movimientos', ['tipo' => 'ingreso', 'metodo' => 'efectivo', 'monto' => '50', 'concepto' => 'Cobro hab. 401'])->assertRedirect();
        $this->post('/cajas/' . $caja->id . '/movimientos', ['tipo' => 'egreso', 'metodo' => 'efectivo', 'monto' => '20', 'concepto' => 'Compra de limpieza'])->assertRedirect();

        $this->get('/cajas/' . $caja->id)->assertOk()->assertSee('Flujo de caja')->assertSee('Cobro hab. 401');

        $this->post('/cajas/' . $caja->id . '/cerrar', ['monto_cierre' => '128', 'observaciones' => 'Faltó cambio'])->assertRedirect('/cajas/' . $caja->id);

        $caja->refresh();
        $this->assertEquals('cerrada', $caja->estado);
        $this->assertEquals(130, (float) $caja->monto_sistema);
        $this->assertEquals(128, (float) $caja->monto_cierre);
        $this->assertEquals(-2, (float) $caja->diferencia);
        $this->assertNotNull($caja->usuario_cierre_id);
        $this->assertNotNull($caja->cerrada_en);
        $this->assertStringContainsString('Faltó cambio', $caja->observaciones);

        $movimientos = $caja->movimientos()->count();
        $this->post('/cajas/' . $caja->id . '/movimientos', ['tipo' => 'ingreso', 'metodo' => 'efectivo', 'monto' => '10', 'concepto' => 'Tarde'])->assertRedirect();
        $this->assertEquals($movimientos, $caja->movimientos()->count());
    }

    public function test_no_se_abren_dos_cajas()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->post('/cajas/abrir', ['monto_apertura' => '100'])->assertRedirect('/cajas');
        $this->post('/cajas/abrir', ['monto_apertura' => '200'])->assertSessionHas('error');

        $this->assertEquals(1, Caja::where('estado', 'abierta')->count());
    }

    public function test_pago_ingresa_a_la_caja_abierta()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->post('/cajas/abrir', ['monto_apertura' => '0'])->assertRedirect('/cajas');

        $reserva = Reserva::whereHas('habitacion', fn ($q) => $q->where('numero', '501'))->first();
        $monto = 100;

        $this->post('/pagos', ['reserva_id' => $reserva->id, 'forma_pago' => 'efectivo', 'monto' => $monto, 'detalle' => 'Pago en caja'])->assertRedirect();

        $caja = Caja::where('estado', 'abierta')->first();
        $movimiento = $caja->movimientos()->where('tipo', 'ingreso')->first();
        $this->assertNotNull($movimiento);
        $this->assertEquals($monto, (float) $movimiento->monto);
        $this->assertNotNull($movimiento->pago_id);
        $this->assertEquals('efectivo', $movimiento->metodo);
        $this->assertEquals($monto, (float) $caja->totalIngresos());
    }

    public function test_reporte_mensual_de_caja()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->post('/cajas/abrir', ['monto_apertura' => '0'])->assertRedirect('/cajas');
        $caja = Caja::where('estado', 'abierta')->first();

        $this->post('/cajas/' . $caja->id . '/movimientos', ['tipo' => 'ingreso', 'metodo' => 'efectivo', 'monto' => '100', 'concepto' => 'Cobro del mes'])->assertRedirect();
        $this->post('/cajas/' . $caja->id . '/movimientos', ['tipo' => 'egreso', 'metodo' => 'efectivo', 'monto' => '30', 'concepto' => 'Compra del mes'])->assertRedirect();
        $this->post('/cajas/' . $caja->id . '/cerrar', ['monto_cierre' => '70'])->assertRedirect();

        $mes = today()->format('Y-m');
        $this->get('/cajas/reportes?mes=' . $mes)->assertOk()->assertSee('Reporte mensual de caja')->assertSee('Cobro del mes')->assertSee('Balance del mes')->assertSee('role="tablist"', false)->assertSee('Reportes')->assertSee('Pagos');

        $respuesta = $this->get('/cajas/reportes/pdf?mes=' . $mes);
        $respuesta->assertOk();
        $this->assertEquals('application/pdf', $respuesta->headers->get('Content-Type'));

        $excel = $this->get('/cajas/reportes/excel?mes=' . $mes);
        $excel->assertOk();
        $this->assertStringContainsString('vnd.ms-excel', $excel->headers->get('Content-Type'));
        $excel->assertSee('Movimientos del mes');
    }

    public function test_pago_comprobante_y_pdf()
    {
        $this->post('/entrar', ['usuario' => 'admin', 'clave' => 'hotel123']);

        $this->post('/pagos', ['reserva_id' => Reserva::first()->id, 'forma_pago' => 'efectivo', 'monto' => 100, 'detalle' => 'prueba'])
            ->assertRedirect();

        $pago = \App\Models\Pago::latest()->first();
        $this->get('/pagos/' . $pago->id . '/comprobante')->assertOk()->assertSee('Comprobante');
        $respuesta = $this->get('/pagos/' . $pago->id . '/pdf');
        $respuesta->assertOk();
        $this->assertEquals('application/pdf', $respuesta->headers->get('Content-Type'));
    }

    public function test_reserva_multiple_habitaciones()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $habs = Habitacion::where('estado', 'disponible')
            ->whereDoesntHave('reservas', fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))
            ->orderBy('numero')->take(2)->get();
        $huesped = \App\Models\Huesped::first();
        $ingreso = today()->toDateString();
        $salida = today()->addDays(2)->toDateString();

        $this->post('/reservas', [
            'huesped_id' => $huesped->id,
            'habitacion_ids' => $habs->pluck('id')->all(),
            'personas_hab' => [$habs[0]->id => 1, $habs[1]->id => 2],
            'fecha_ingreso' => $ingreso,
            'fecha_salida' => $salida,
            'hora_ingreso' => '15:00',
            'hora_salida' => '12:00',
            'otros' => 'Cuna extra',
        ])->assertRedirect();

        $reserva = Reserva::where('otros', 'Cuna extra')->first();
        $this->assertNotNull($reserva);
        $this->assertEquals(2, $reserva->detalles()->count());
        $this->assertEquals(3, (int) $reserva->personas);
        $this->assertEquals('Cuna extra', $reserva->otros);
        $esperado = 2 * ((float) $habs[0]->precio + (float) $habs[1]->precio);
        $this->assertEquals($esperado, (float) $reserva->total);
    }

    public function test_validacion_de_fechas()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $hab = Habitacion::where('estado', 'disponible')->first();
        $huesped = \App\Models\Huesped::first();
        $base = [
            'huesped_id' => $huesped->id,
            'habitacion_ids' => [$hab->id],
            'personas_hab' => [$hab->id => 1],
            'hora_ingreso' => '15:00',
            'hora_salida' => '12:00',
        ];

        // Llegada en el pasado.
        $this->post('/reservas', $base + [
            'fecha_ingreso' => today()->subDay()->toDateString(),
            'fecha_salida' => today()->addDay()->toDateString(),
        ])->assertSessionHasErrors('fecha_ingreso');

        // Salida antes que la llegada.
        $this->post('/reservas', $base + [
            'fecha_ingreso' => today()->addDays(3)->toDateString(),
            'fecha_salida' => today()->addDays(2)->toDateString(),
        ])->assertSessionHasErrors('fecha_salida');

        // Más de 30 noches.
        $this->post('/reservas', $base + [
            'fecha_ingreso' => today()->toDateString(),
            'fecha_salida' => today()->addDays(31)->toDateString(),
        ])->assertSessionHasErrors('fecha_salida');
    }

    public function test_otros_reemplaza_garantia_y_respaldos_ruta()
    {
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasColumn('reservas', 'otros'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('reservas', 'garantia_tipo'));

        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->get('/respaldos')->assertForbidden();

        $this->post('/entrar', ['usuario' => 'admin', 'clave' => 'hotel123']);
        $this->get('/respaldos')->assertOk()->assertSee('Copias de seguridad');
    }

    public function test_reportes_y_pdf()
    {
        $this->post('/entrar', ['usuario' => 'admin', 'clave' => 'hotel123']);
        $this->get('/reportes/ocupacion')->assertOk()->assertSee('Reporte de ocupación');
        $this->get('/reportes/ingresos')->assertOk()->assertSee('Reporte de ingresos');
        $this->get('/reportes/ocupacion/pdf')->assertOk();
        $this->get('/reportes/ingresos/pdf')->assertOk();
    }

    public function test_reporte_general_con_pdf_y_excel()
    {
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);

        $this->get('/reportes')->assertOk()
            ->assertSee('Reportes y contabilidad')
            ->assertSee('Ingresos y egresos')
            ->assertSee('Habitaciones ocupadas')
            ->assertSee('Habitaciones libres');

        $desde = today()->startOfMonth()->toDateString();
        $hasta = today()->toDateString();
        $this->get("/reportes?desde={$desde}&hasta={$hasta}")->assertOk();
        $this->get("/reportes?desde={$hasta}&hasta={$desde}")->assertSessionHasErrors('hasta');

        $pdf = $this->get("/reportes/pdf?desde={$desde}&hasta={$hasta}");
        $pdf->assertOk();
        $this->assertEquals('application/pdf', $pdf->headers->get('Content-Type'));

        $excel = $this->get("/reportes/excel?desde={$desde}&hasta={$hasta}");
        $excel->assertOk();
        $this->assertStringContainsString('vnd.ms-excel', $excel->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', $excel->headers->get('Content-Disposition'));
        $excel->assertSee('Habitaciones libres');

        $hoy = today()->toDateString();
        $this->get("/reportes?desde={$hoy}&hasta={$hoy}")->assertOk()->assertSee('Estadísticas del periodo');
        $siete = today()->subDays(6)->toDateString();
        $this->get("/reportes?desde={$siete}&hasta={$hoy}")->assertOk()->assertSee('Ticket promedio');
    }

    public function test_contabilidad_precisa_en_reportes()
    {
        // Seed demo: ingresos 730 (500 efectivo + 230 transferencia con pago),
        // egresos 120. Aquí se suma: ingresos 900, egresos 120.
        $this->post('/entrar', ['usuario' => 'recepcion', 'clave' => 'hotel123']);
        $this->post('/cajas/abrir', ['monto_apertura' => 200])->assertRedirect('/cajas');
        $caja = \App\Models\Caja::where('estado', 'abierta')->first();

        $this->post("/cajas/{$caja->id}/movimientos", ['tipo' => 'ingreso', 'metodo' => 'efectivo', 'monto' => 500, 'concepto' => 'Cobro demo'])->assertRedirect();
        $this->post("/cajas/{$caja->id}/movimientos", ['tipo' => 'egreso', 'metodo' => 'efectivo', 'monto' => 120, 'concepto' => 'Limpieza demo'])->assertRedirect();
        $this->post("/cajas/{$caja->id}/movimientos", ['tipo' => 'ingreso', 'metodo' => 'transferencia', 'monto' => 300, 'concepto' => 'Anticipo demo'])->assertRedirect();

        // r5 (AUR-1005): total 630, pagos 300 + 230 del seed → saldo 100.
        $r5 = \App\Models\Reserva::where('codigo', 'AUR-1005')->first();
        $this->assertEquals(100, (float) $r5->saldo());
        $this->post('/pagos', ['reserva_id' => $r5->id, 'forma_pago' => 'efectivo', 'monto' => 100, 'detalle' => 'saldo'])->assertRedirect();
        $this->assertEquals(0, (float) $r5->fresh()->saldo());

        // Esperado en efectivo: 200 + 500 + 100 − 120 = 680.
        $this->post("/cajas/{$caja->id}/cerrar", ['monto_cierre' => 680])->assertRedirect();
        $this->assertEquals(0, (float) $caja->fresh()->diferencia);

        // Totales periodo: ingresos 1630, egresos 240, balance 1390.
        $reporte = $this->get('/reportes')->assertOk();
        $reporte->assertSee('Bs 1,630')->assertSee('Bs 240')->assertSee('Bs 1,390');
        $reporte->assertSee('+Bs 1,100')->assertSee('Bs 530');
        $reporte->assertSee('Reservas Bs 330');
        $reporte->assertSee('Cobro demo')->assertSee('Limpieza demo');
        $reporte->assertSee('Pago reserva AUR-1005');
        $reporte->assertSee('Estadísticas del periodo')->assertSee('Ticket promedio');

        $mensual = $this->get('/cajas/reportes')->assertOk();
        $mensual->assertSee('Ingresos Bs 1,630.00')->assertSee('Balance Bs 1,390.00');

        $excel = $this->get('/reportes/excel');
        $excel->assertOk();
        $excel->assertSee('1,630.00')->assertSee('1,390.00')->assertSee('Pago reserva AUR-1005');
    }
}
