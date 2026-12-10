<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Pago;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservaController extends Controller
{
    public function indice(Request $peticion)
    {
        $buscar = $peticion->get('buscar');
        $estado = $peticion->get('estado');
        $reservas = Reserva::with(['huesped', 'habitacion', 'detalles.habitacion'])
            ->when($estado, fn ($c) => $c->where('estado', $estado))
            ->when($buscar, function ($c) use ($buscar) {
                $c->where(function ($q) use ($buscar) {
                    $q->where('codigo', 'like', "%{$buscar}%")
                        ->orWhereHas('huesped', fn ($h) => $h->where('nombres', 'like', "%{$buscar}%")
                            ->orWhere('documento', 'like', "%{$buscar}%"));
                });
            })
            ->latest()->paginate(10)->withQueryString();

        return view('reservas.indice', compact('reservas', 'buscar', 'estado'));
    }

    public function salidas()
    {
        $reservas = Reserva::with(['huesped', 'habitacion', 'detalles.habitacion', 'pagos'])
            ->where('estado', 'en_curso')
            ->orderBy('fecha_salida')
            ->orderBy('hora_salida')
            ->get();

        return view('reservas.salidas', compact('reservas'));
    }

    public function crear()
    {
        $huespedes = Huesped::orderBy('nombres')->get();
        $habitaciones = Habitacion::with('piso')
            ->where('estado', 'disponible')
            ->whereDoesntHave('reservas', fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))
            ->whereDoesntHave('reservaDetalles', fn ($c) => $c->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])))
            ->orderBy('numero')->get();

        return view('reservas.crear', compact('huespedes', 'habitaciones'));
    }

    /** Reglas comunes de fechas y datos para reserva programada. */
    protected function reglasReservaProgramada(): array
    {
        $hoy = today()->toDateString();

        return [
            'huesped_id' => ['required', 'integer', 'exists:huespedes,id'],
            'habitacion_ids' => ['required', 'array', 'min:1', 'max:10'],
            'habitacion_ids.*' => ['required', 'integer', 'distinct', 'exists:habitaciones,id'],
            'personas_hab' => ['required', 'array'],
            'personas_hab.*' => ['required', 'integer', 'min:1', 'max:20'],
            'fecha_ingreso' => ['required', 'date', 'after_or_equal:' . $hoy],
            'fecha_salida' => ['required', 'date', 'after:fecha_ingreso'],
            'hora_ingreso' => ['nullable', 'date_format:H:i'],
            'hora_salida' => ['nullable', 'date_format:H:i'],
            'otros' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function mensajesReserva(): array
    {
        return [
            'huesped_id.required' => 'Selecciona un huésped.',
            'habitacion_ids.required' => 'Selecciona al menos una habitación.',
            'habitacion_ids.min' => 'Selecciona al menos una habitación.',
            'habitacion_ids.max' => 'Máximo 10 habitaciones por reserva.',
            'habitacion_ids.*.distinct' => 'Hay habitaciones duplicadas.',
            'habitacion_ids.*.exists' => 'Una habitación seleccionada no existe.',
            'personas_hab.required' => 'Indica las personas por habitación.',
            'personas_hab.*.min' => 'Cada habitación necesita al menos 1 persona.',
            'personas_hab.*.max' => 'Máximo 20 personas por habitación.',
            'fecha_ingreso.required' => 'La fecha de llegada es obligatoria.',
            'fecha_ingreso.after_or_equal' => 'La llegada no puede ser una fecha pasada.',
            'fecha_salida.required' => 'La fecha de salida es obligatoria.',
            'fecha_salida.after' => 'La salida debe ser posterior a la llegada.',
            'hora_ingreso.date_format' => 'La hora de llegada no es válida (HH:MM).',
            'hora_salida.date_format' => 'La hora de salida no es válida (HH:MM).',
            'otros.max' => 'El campo Otros no puede pasar de 255 caracteres.',
        ];
    }

    /** Valida tope de noches (30) y devuelve cantidad. */
    protected function nochesValidas(string $ingreso, string $salida, int $max = 30): int
    {
        $noches = Carbon::parse($ingreso)->diffInDays(Carbon::parse($salida));
        if ($noches < 1) {
            throw ValidationException::withMessages(['fecha_salida' => 'La salida debe ser al menos 1 noche después de la llegada.']);
        }
        if ($noches > $max) {
            throw ValidationException::withMessages(['fecha_salida' => "La estadía no puede pasar de {$max} noches."]);
        }

        return $noches;
    }

    public function guardar(Request $peticion)
    {
        $datos = $peticion->validate($this->reglasReservaProgramada(), $this->mensajesReserva());
        $noches = $this->nochesValidas($datos['fecha_ingreso'], $datos['fecha_salida']);

        $reserva = DB::transaction(function () use ($datos, $noches) {
            $habitaciones = Habitacion::whereIn('id', $datos['habitacion_ids'])->lockForUpdate()->get()->keyBy('id');

            if ($habitaciones->count() !== count(array_unique($datos['habitacion_ids']))) {
                throw ValidationException::withMessages(['habitacion_ids' => 'Una habitación seleccionada ya no existe.']);
            }

            $total = 0;
            $detalles = [];
            foreach ($datos['habitacion_ids'] as $habId) {
                $hab = $habitaciones[$habId];
                $personas = (int) ($datos['personas_hab'][$habId] ?? $datos['personas_hab'][0] ?? 1);
                if ($personas < 1) {
                    throw ValidationException::withMessages(["personas_hab.{$habId}" => 'Cada habitación necesita al menos 1 persona.']);
                }
                if ($personas > $hab->capacidad) {
                    throw ValidationException::withMessages(["personas_hab.{$habId}" => "La Hab. {$hab->numero} solo admite {$hab->capacidad} persona(s)."]);
                }
                if (! $this->habitacionLibre($hab->id, $datos['fecha_ingreso'], $datos['fecha_salida'])) {
                    throw ValidationException::withMessages(['habitacion_ids' => "La Hab. {$hab->numero} no está libre en esas fechas."]);
                }
                $sub = $noches * $hab->precio;
                $total += $sub;
                $detalles[] = ['hab' => $hab, 'personas' => $personas, 'sub' => $sub];
            }

            $nueva = Reserva::create([
                'codigo' => 'TMP',
                'huesped_id' => $datos['huesped_id'],
                'habitacion_id' => $detalles[0]['hab']->id,
                'fecha_ingreso' => $datos['fecha_ingreso'],
                'fecha_salida' => $datos['fecha_salida'],
                'hora_ingreso' => $datos['hora_ingreso'] ?? '15:00',
                'hora_salida' => $datos['hora_salida'] ?? '12:00',
                'personas' => array_sum(array_column($detalles, 'personas')),
                'otros' => $datos['otros'] ?? null,
                'total' => $total,
                'estado' => 'confirmada',
            ]);
            $nueva->update(['codigo' => 'AUR-' . str_pad($nueva->id + 1000, 4, '0', STR_PAD_LEFT)]);

            foreach ($detalles as $d) {
                $nueva->detalles()->create([
                    'habitacion_id' => $d['hab']->id,
                    'personas' => $d['personas'],
                    'precio_noche' => $d['hab']->precio,
                    'subtotal' => $d['sub'],
                ]);
            }

            return $nueva;
        });

        $n = count($datos['habitacion_ids']);

        return redirect()->route('reservas.mostrar', $reserva)->with('ok', "Reserva {$reserva->codigo} creada ({$n} habitación(es))");
    }

    public function mostrar(Reserva $reserva)
    {
        $reserva->load(['huesped', 'habitacion', 'detalles.habitacion', 'pagos']);
        $this->sincronizarDetalles($reserva);

        return view('reservas.mostrar', compact('reserva'));
    }

    public function editar(Reserva $reserva)
    {
        $reserva->load('detalles');
        $this->sincronizarDetalles($reserva);
        $huespedes = Huesped::orderBy('nombres')->get();
        // En edición se muestran: las de la reserva + las libres en esas fechas.
        $habitaciones = Habitacion::with('piso')
            ->where(function ($c) use ($reserva) {
                $ids = $reserva->detalles->pluck('habitacion_id')->push($reserva->habitacion_id)->filter()->unique()->values()->all();
                $c->whereIn('id', $ids ?: [0])
                    ->orWhere(function ($q) use ($reserva) {
                        $q->where('estado', 'disponible')
                            ->whereDoesntHave('reservas', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])->where('id', '!=', $reserva->id));
                    });
            })
            ->orderBy('numero')->get();

        return view('reservas.editar', compact('reserva', 'huespedes', 'habitaciones'));
    }

    public function actualizar(Request $peticion, Reserva $reserva)
    {
        if (in_array($reserva->estado, ['en_curso', 'finalizada'])) {
            return back()->with('error', 'Una reserva en curso o finalizada ya no se edita, usa check-out');
        }

        $datos = $peticion->validate($this->reglasReservaProgramada(), $this->mensajesReserva());
        $noches = $this->nochesValidas($datos['fecha_ingreso'], $datos['fecha_salida']);

        DB::transaction(function () use ($datos, $noches, $reserva) {
            $habitaciones = Habitacion::whereIn('id', $datos['habitacion_ids'])->lockForUpdate()->get()->keyBy('id');

            if ($habitaciones->count() !== count(array_unique($datos['habitacion_ids']))) {
                throw ValidationException::withMessages(['habitacion_ids' => 'Una habitación seleccionada ya no existe.']);
            }

            $total = 0;
            $detalles = [];
            foreach ($datos['habitacion_ids'] as $habId) {
                $hab = $habitaciones[$habId];
                $personas = (int) ($datos['personas_hab'][$habId] ?? 1);
                if ($personas > $hab->capacidad) {
                    throw ValidationException::withMessages(["personas_hab.{$habId}" => "La Hab. {$hab->numero} solo admite {$hab->capacidad} persona(s)."]);
                }
                if (! $this->habitacionLibre($hab->id, $datos['fecha_ingreso'], $datos['fecha_salida'], $reserva->id)) {
                    throw ValidationException::withMessages(['habitacion_ids' => "La Hab. {$hab->numero} no está libre en esas fechas."]);
                }
                $sub = $noches * $hab->precio;
                $total += $sub;
                $detalles[] = ['hab' => $hab, 'personas' => $personas, 'sub' => $sub];
            }

            $reserva->update([
                'huesped_id' => $datos['huesped_id'],
                'habitacion_id' => $detalles[0]['hab']->id,
                'fecha_ingreso' => $datos['fecha_ingreso'],
                'fecha_salida' => $datos['fecha_salida'],
                'hora_ingreso' => $datos['hora_ingreso'] ?? '15:00',
                'hora_salida' => $datos['hora_salida'] ?? '12:00',
                'personas' => array_sum(array_column($detalles, 'personas')),
                'otros' => $datos['otros'] ?? null,
                'total' => $total,
            ]);

            $reserva->detalles()->delete();
            foreach ($detalles as $d) {
                $reserva->detalles()->create([
                    'habitacion_id' => $d['hab']->id,
                    'personas' => $d['personas'],
                    'precio_noche' => $d['hab']->precio,
                    'subtotal' => $d['sub'],
                ]);
            }
        });

        return redirect()->route('reservas.mostrar', $reserva)->with('ok', 'Reserva actualizada');
    }

    public function eliminar(Reserva $reserva)
    {
        return back()->with('error', 'Función desactivada en modo demo. Ningún usuario puede eliminar.');
    }

    /** Habitaciones vinculadas (principal + detalle) para check-in/out. */
    protected function habitacionesDe(Reserva $reserva)
    {
        $this->sincronizarDetalles($reserva);
        $ids = $reserva->detalles()->pluck('habitacion_id')->push($reserva->habitacion_id)->filter()->unique()->values();

        return Habitacion::whereIn('id', $ids)->lockForUpdate()->get();
    }

    public function checkin(Reserva $reserva)
    {
        if (! in_array($reserva->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Solo se puede hacer check-in de una reserva pendiente o confirmada');
        }

        DB::transaction(function () use ($reserva) {
            $hoy = today()->toDateString();
            if ($reserva->fecha_ingreso->toDateString() > $hoy) {
                throw ValidationException::withMessages(['fecha_ingreso' => 'La llegada es futura (' . $reserva->fecha_ingreso->format('d/m/Y') . '). El check-in se hace el día de ingreso.']);
            }
            $habitaciones = $this->habitacionesDe($reserva);
            foreach ($habitaciones as $habitacion) {
                if (! $this->habitacionLibre($habitacion->id, $reserva->fecha_ingreso, $reserva->fecha_salida, $reserva->id)) {
                    throw ValidationException::withMessages(['habitacion_ids' => 'La Hab. ' . $habitacion->numero . ' ya está ocupada en esas fechas']);
                }
            }
            $reserva->update(['estado' => 'en_curso']);
            foreach ($habitaciones as $habitacion) {
                $habitacion->update(['estado' => 'ocupada']);
            }
        });

        $reserva->refresh();

        return redirect()->route('reservas.mostrar', $reserva)->with('ok', 'Check-in registrado (' . $reserva->detalles()->count() . ' habitación(es))');
    }

    public function checkout(Reserva $reserva)
    {
        if ($reserva->estado !== 'en_curso') {
            return back()->with('error', 'Solo se puede hacer check-out de una reserva en curso');
        }

        DB::transaction(function () use ($reserva) {
            $habitaciones = $this->habitacionesDe($reserva);
            $reserva->update(['estado' => 'finalizada']);
            foreach ($habitaciones as $habitacion) {
                $habitacion->update(['estado' => 'limpieza']);
            }
        });

        return redirect()->route('reservas.salidas')->with('ok', 'Check-out registrado. Habitaciones pasan a limpieza');
    }

    public function cancelar(Reserva $reserva)
    {
        if (! in_array($reserva->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Solo se puede cancelar una reserva pendiente o confirmada');
        }

        $reserva->update(['estado' => 'cancelada']);

        return redirect()->route('reservas.mostrar', $reserva)->with('ok', 'Reserva cancelada');
    }

    public function ocupar(Request $peticion)
    {
        $personas = max(1, (int) $peticion->get('personas', 1));
        $ducha = $peticion->boolean('ducha_privada');
        $habitaciones = Habitacion::with('piso')->where('estado', 'disponible')
            ->whereDoesntHave('reservas', fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))
            ->whereDoesntHave('reservaDetalles', fn ($c) => $c->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])))
            ->where('capacidad', '>=', $personas)
            ->when($ducha, fn ($c) => $c->where('bano', 'privado'))
            ->orderBy('precio')->get();
        $alternativas = Habitacion::with('piso')->where('estado', 'disponible')
            ->whereDoesntHave('reservas', fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))
            ->whereDoesntHave('reservaDetalles', fn ($c) => $c->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])))
            ->where(function ($c) use ($personas, $ducha) {
                $c->where('capacidad', '<', $personas);
                if ($ducha) {
                    $c->orWhere('bano', 'compartido');
                }
            })->orderBy('precio')->take(4)->get();

        return view('reservas.ocupar', compact('personas', 'ducha', 'habitaciones', 'alternativas'));
    }

    public function guardarOcupacion(Request $peticion)
    {
        // Ocupación directa de 1 habitación (compat). Para varias usar ocuparRapida.
        $datos = $peticion->validate([
            'documento' => ['required', 'string', 'max:30'],
            'nombres' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['nullable', 'string', 'max:100'],
            'celular' => ['nullable', 'string', 'max:30'],
            'habitacion_id' => ['required', 'exists:habitaciones,id'],
            'personas' => ['required', 'integer', 'min:1', 'max:20'],
            'noches' => ['required', 'integer', 'min:1', 'max:30'],
            'otros' => ['nullable', 'string', 'max:255'],
        ], [
            'documento.required' => 'El documento es obligatorio.',
            'nombres.required' => 'El nombre es obligatorio.',
            'personas.min' => 'Al menos 1 persona.',
            'noches.max' => 'Máximo 30 noches.',
            'otros.max' => 'El campo Otros no puede pasar de 255 caracteres.',
        ]);

        $reserva = DB::transaction(function () use ($datos) {
            $habitacion = Habitacion::whereKey($datos['habitacion_id'])->lockForUpdate()->firstOrFail();

            if ($datos['personas'] > $habitacion->capacidad) {
                throw ValidationException::withMessages(['personas' => 'La Hab. ' . $habitacion->numero . ' solo admite ' . $habitacion->capacidad . ' persona(s).']);
            }
            if ($habitacion->estado !== 'disponible') {
                throw ValidationException::withMessages(['habitacion_id' => 'La habitación ya no está libre']);
            }
            if ($habitacion->reservas()->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])->exists()
                || $habitacion->reservaDetalles()->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))->exists()) {
                throw ValidationException::withMessages(['habitacion_id' => 'La habitación tiene una reserva activa, haz el check-in desde Reservas']);
            }

            $huesped = Huesped::where('documento', $datos['documento'])->lockForUpdate()->first();
            if (! $huesped) {
                $huesped = Huesped::create([
                    'documento' => $datos['documento'],
                    'nombres' => $datos['nombres'],
                    'apellido_paterno' => $datos['apellido_paterno'] ?? null,
                    'celular' => $datos['celular'] ?? null,
                    'tipo' => 'nuevo',
                ]);
            }

            $ingreso = today();
            $salida = today()->addDays((int) $datos['noches']);
            $nueva = Reserva::create([
                'codigo' => 'TMP',
                'huesped_id' => $huesped->id,
                'habitacion_id' => $habitacion->id,
                'fecha_ingreso' => $ingreso,
                'fecha_salida' => $salida,
                'personas' => $datos['personas'],
                'otros' => $datos['otros'] ?? null,
                'total' => $datos['noches'] * $habitacion->precio,
                'estado' => 'en_curso',
            ]);
            $nueva->update(['codigo' => 'AUR-' . str_pad($nueva->id + 1000, 4, '0', STR_PAD_LEFT)]);
            $nueva->detalles()->create([
                'habitacion_id' => $habitacion->id,
                'personas' => $datos['personas'],
                'precio_noche' => $habitacion->precio,
                'subtotal' => $datos['noches'] * $habitacion->precio,
            ]);
            $habitacion->update(['estado' => 'ocupada']);

            return $nueva;
        });

        return redirect()->route('reservas.mostrar', $reserva)->with('ok', $reserva->huesped->nombres . ' ocupó la Hab. ' . $reserva->habitacion->numero);
    }

    public function ocuparRapida(Request $peticion)
    {
        $datos = $peticion->validate([
            'habitacion_ids' => ['required', 'array', 'min:1', 'max:10'],
            'habitacion_ids.*' => ['required', 'integer', 'distinct', 'exists:habitaciones,id'],
            'habitacion_id' => ['nullable', 'integer', 'exists:habitaciones,id'],
            'huesped_id' => ['nullable', 'exists:huespedes,id'],
            'documento' => ['nullable', 'required_without:huesped_id', 'string', 'max:30'],
            'nombres' => ['nullable', 'required_without:huesped_id', 'string', 'max:100'],
            'apellido_paterno' => ['nullable', 'string', 'max:100'],
            'celular' => ['nullable', 'string', 'max:30'],
            'personas_hab' => ['nullable', 'array'],
            'personas_hab.*' => ['nullable', 'integer', 'min:1', 'max:20'],
            'personas' => ['nullable', 'integer', 'min:1', 'max:20'],
            'noches' => ['required', 'integer', 'min:1', 'max:30'],
            'hora_ingreso' => ['required', 'date_format:H:i'],
            'hora_salida' => ['required', 'date_format:H:i'],
            'otros' => ['nullable', 'string', 'max:255'],
            'cobrar' => ['nullable', 'boolean'],
            'forma_pago' => ['required', 'in:efectivo,transferencia'],
            'pago_monto' => ['nullable', 'numeric', 'min:0'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ], [
            'habitacion_ids.required' => 'Selecciona al menos una habitación.',
            'habitacion_ids.max' => 'Máximo 10 habitaciones por check-in.',
            'noches.max' => 'Máximo 30 noches.',
            'hora_ingreso.date_format' => 'La hora de llegada no es válida.',
            'hora_salida.date_format' => 'La hora de salida no es válida.',
            'otros.max' => 'El campo Otros no puede pasar de 255 caracteres.',
            'documento.required_without' => 'Indica el documento o elige un cliente registrado.',
            'nombres.required_without' => 'Indica el nombre o elige un cliente registrado.',
        ]);

        // Compat: si llega habitacion_id suelto (form viejo), úsalo.
        if (empty($datos['habitacion_ids']) && ! empty($datos['habitacion_id'])) {
            $datos['habitacion_ids'] = [$datos['habitacion_id']];
        }

        $reserva = DB::transaction(function () use ($datos) {
            $habitaciones = Habitacion::whereIn('id', $datos['habitacion_ids'])->lockForUpdate()->get()->keyBy('id');
            if ($habitaciones->count() !== count(array_unique($datos['habitacion_ids']))) {
                throw ValidationException::withMessages(['habitacion_ids' => 'Una habitación ya no existe.']);
            }

            $total = 0;
            $detalles = [];
            foreach ($datos['habitacion_ids'] as $habId) {
                $habitacion = $habitaciones[$habId];
                $personas = (int) ($datos['personas_hab'][$habId] ?? $datos['personas'] ?? 1);
                if ($personas < 1) {
                    $personas = 1;
                }
                if ($personas > $habitacion->capacidad) {
                    throw ValidationException::withMessages(['personas' => 'La Hab. ' . $habitacion->numero . ' solo admite ' . $habitacion->capacidad . ' persona(s)']);
                }
                if ($habitacion->estado !== 'disponible') {
                    throw ValidationException::withMessages(['habitacion_ids' => 'La Hab. ' . $habitacion->numero . ' ya no está libre']);
                }
                if ($habitacion->reservas()->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])->exists()
                    || $habitacion->reservaDetalles()->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))->exists()) {
                    throw ValidationException::withMessages(['habitacion_ids' => 'La Hab. ' . $habitacion->numero . ' tiene una reserva activa']);
                }
                $sub = (int) $datos['noches'] * $habitacion->precio;
                $total += $sub;
                $detalles[] = ['hab' => $habitacion, 'personas' => $personas, 'sub' => $sub];
            }

            if (! empty($datos['huesped_id'])) {
                $huesped = Huesped::whereKey($datos['huesped_id'])->lockForUpdate()->firstOrFail();
            } else {
                $huesped = Huesped::where('documento', $datos['documento'])->lockForUpdate()->first();
                if (! $huesped) {
                    $this->validarDocumento($datos['documento']);
                    $huesped = Huesped::create([
                        'documento' => $datos['documento'],
                        'nombres' => $datos['nombres'],
                        'apellido_paterno' => $datos['apellido_paterno'] ?? null,
                        'celular' => $datos['celular'] ?? null,
                        'tipo' => 'nuevo',
                    ]);
                }
            }

            if (! empty($datos['cobrar']) && ($datos['pago_monto'] ?? 0) > $total) {
                throw ValidationException::withMessages(['pago_monto' => 'El anticipo no puede pasar el total de Bs ' . number_format($total, 0)]);
            }

            $ingreso = today();
            $salida = today()->addDays((int) $datos['noches']);
            $primera = $detalles[0]['hab'];
            $nueva = Reserva::create([
                'codigo' => 'TMP',
                'huesped_id' => $huesped->id,
                'habitacion_id' => $primera->id,
                'fecha_ingreso' => $ingreso,
                'fecha_salida' => $salida,
                'hora_ingreso' => $datos['hora_ingreso'] . ':00',
                'hora_salida' => $datos['hora_salida'] . ':00',
                'personas' => array_sum(array_column($detalles, 'personas')),
                'otros' => $datos['otros'] ?? null,
                'total' => $total,
                'estado' => 'en_curso',
            ]);
            $nueva->update(['codigo' => 'AUR-' . str_pad($nueva->id + 1000, 4, '0', STR_PAD_LEFT)]);
            foreach ($detalles as $d) {
                $nueva->detalles()->create([
                    'habitacion_id' => $d['hab']->id,
                    'personas' => $d['personas'],
                    'precio_noche' => $d['hab']->precio,
                    'subtotal' => $d['sub'],
                ]);
                $d['hab']->update(['estado' => 'ocupada']);
            }

            if (! empty($datos['cobrar']) && ($datos['pago_monto'] ?? 0) > 0) {
                $detalle = 'Anticipo';
                if ($datos['forma_pago'] === 'transferencia' && ! empty($datos['referencia'])) {
                    $detalle .= ' · Ref. ' . $datos['referencia'];
                }
                $anticipo = Pago::create([
                    'reserva_id' => $nueva->id,
                    'forma_pago' => $datos['forma_pago'],
                    'monto' => $datos['pago_monto'],
                    'detalle' => $detalle,
                    'fecha_pago' => now(),
                    'estado' => 'pagado',
                ]);

                $habNums = implode(',', array_map(fn ($d) => $d['hab']->numero, $detalles));
                Caja::registrar([
                    'tipo' => 'ingreso',
                    'metodo' => $anticipo->forma_pago,
                    'monto' => $anticipo->monto,
                    'concepto' => 'Anticipo Hab. ' . $habNums,
                    'referencia' => $datos['referencia'] ?? null,
                    'pago_id' => $anticipo->id,
                ]);
            }

            return $nueva;
        });

        $n = count($datos['habitacion_ids']);

        return redirect()->route('reservas.mostrar', $reserva)->with('ok', $reserva->huesped->nombres . " ocupó {$n} habitación(es) (" . $reserva->codigo . ')');
    }

    protected function validarDocumento(?string $documento): void
    {
        if ($documento === null || strlen(trim($documento)) < 4) {
            throw ValidationException::withMessages(['documento' => 'El documento debe tener al menos 4 caracteres.']);
        }
    }

    /** Crea el detalle faltante en reservas antiguas de 1 habitación. */
    protected function sincronizarDetalles(Reserva $reserva): void
    {
        $reserva->loadMissing('detalles');
        if ($reserva->detalles->isEmpty() && $reserva->habitacion_id) {
            $hab = Habitacion::find($reserva->habitacion_id);
            if ($hab) {
                $noches = max(1, Carbon::parse($reserva->fecha_ingreso)->diffInDays(Carbon::parse($reserva->fecha_salida)));
                $reserva->detalles()->firstOrCreate(
                    ['habitacion_id' => $hab->id],
                    ['personas' => max(1, (int) $reserva->personas), 'precio_noche' => $hab->precio, 'subtotal' => $noches * $hab->precio]
                );
                $reserva->load('detalles.habitacion');
            }
        }
    }

    protected function habitacionLibre($habitacionId, $ingreso, $salida, $ignorar = null): bool
    {
        $ocupadaPrincipal = Reserva::where('habitacion_id', $habitacionId)
            ->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])
            ->when($ignorar, fn ($c) => $c->where('id', '!=', $ignorar))
            ->where('fecha_ingreso', '<', $salida)
            ->where('fecha_salida', '>', $ingreso)
            ->exists();

        if ($ocupadaPrincipal) {
            return false;
        }

        return ! \App\Models\ReservaHabitacion::where('habitacion_id', $habitacionId)
            ->whereHas('reserva', fn ($c) => $c
                ->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])
                ->when($ignorar, fn ($q) => $q->where('id', '!=', $ignorar))
                ->where('fecha_ingreso', '<', $salida)
                ->where('fecha_salida', '>', $ingreso))
            ->exists();
    }
}
