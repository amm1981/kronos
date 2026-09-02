<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class RelojController extends Controller
{
    // Endpoint para registrar una marca individual (emulador)
    public function marcar(Request $request)
    {
        $this->authorizeRelojRequest($request);

        $request->validate([
            'dni' => 'required|string',
            'timestamp' => 'nullable|date', // Si no se envía, usa la hora actual del servidor
        ]);

        $trabajador = Trabajador::with('horario.dias')->where('dni', $request->dni)->where('estado', true)->first();

        if (! $trabajador) {
            return response()->json(['success' => false, 'message' => 'Trabajador no encontrado o inactivo.'], 404);
        }

        $ahora = $request->timestamp ? Carbon::parse($request->timestamp) : Carbon::now();
        $fecha = $ahora->toDateString();
        $horaRealStr = $ahora->format('H:i');

        // Ver si ya tiene marca de entrada hoy
        $marcaHoy = Marca::where('trabajador_id', $trabajador->id)
            ->where('fecha', $fecha)
            ->first();

        // Si no tiene marca de entrada registrada hoy, registramos entrada
        if (! $marcaHoy) {
            return $this->procesarEntrada($trabajador, $fecha, $horaRealStr);
        } elseif (! $marcaHoy->hora_salida) {
            // Validar que hayan pasado al menos 15 minutos desde su entrada
            $horaEntradaRegistrada = Carbon::createFromFormat('H:i', substr($marcaHoy->hora_entrada, 0, 5));
            $horaActual = Carbon::createFromFormat('H:i', $horaRealStr);

            if ($horaEntradaRegistrada->diffInMinutes($horaActual) < 15) {
                return response()->json([
                    'success' => false,
                    'message' => 'Por seguridad, debe esperar al menos 15 minutos desde su ingreso para poder registrar su salida.',
                ], 400);
            }

            // Ya tiene entrada pero no salida, registramos salida
            return $this->procesarSalida($marcaHoy, $trabajador, $fecha, $horaRealStr);
        } else {
            return response()->json(['success' => false, 'message' => 'El trabajador ya completó su entrada y salida por hoy.'], 400);
        }
    }

    private function procesarEntrada($trabajador, $fecha, $horaRealStr)
    {
        $minutosTardanza = 0;
        $estado = 'Asistió';
        $hEntradaCalculada = $horaRealStr;

        $diaSemana = Carbon::parse($fecha)->dayOfWeekIso;

        if ($trabajador->dia_descanso && $diaSemana == $trabajador->dia_descanso) {
            $horarioDia = null;
        } else {
            $horarioDia = $trabajador->horario ? $trabajador->horario->dias->where('dia_semana', $diaSemana)->first() : null;
        }

        if ($horarioDia && $horarioDia->hora_entrada) {
            $hEntradaReal = Carbon::createFromFormat('H:i', $horaRealStr);
            $hEntradaEsperada = Carbon::parse($horarioDia->hora_entrada);

            // Logica Tolerancia 10 minutos
            if ($hEntradaReal->greaterThan($hEntradaEsperada)) {
                $diferencia = $hEntradaEsperada->diffInMinutes($hEntradaReal);
                if ($diferencia > 10) {
                    $minutosTardanza = $diferencia;
                    $estado = 'Tardanza';
                    $hEntradaCalculada = $horaRealStr; // Pierde tolerancia
                } else {
                    $hEntradaCalculada = substr($horarioDia->hora_entrada, 0, 5); // Aplica tolerancia
                }
            } else {
                $hEntradaCalculada = substr($horarioDia->hora_entrada, 0, 5); // Llegó antes o a tiempo
            }
        } else {
            if ($trabajador->dia_descanso && $diaSemana == $trabajador->dia_descanso) {
                $estado = 'Trabajó en Día de Descanso';
            } else {
                $estado = 'Día Libre Trabajado';
            }
        }

        Marca::create([
            'trabajador_id' => $trabajador->id,
            'fecha' => $fecha,
            'hora_entrada' => $horaRealStr,
            'hora_entrada_calculada' => $hEntradaCalculada,
            'minutos_tardanza' => $minutosTardanza,
            'estado_asistencia' => $estado,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Entrada registrada ($horaRealStr)",
            'data' => [
                'trabajador' => $trabajador->nombres.' '.$trabajador->apellidos,
                'hora' => $horaRealStr,
                'tipo' => 'ENTRADA',
            ],
        ], 200);
    }

    private function procesarSalida($marcaHoy, $trabajador, $fecha, $horaRealStr)
    {
        $minutosExtras = 0;
        $hSalidaCalculada = $horaRealStr;

        $diaSemana = Carbon::parse($fecha)->dayOfWeekIso;

        if ($trabajador->dia_descanso && $diaSemana == $trabajador->dia_descanso) {
            $horarioDia = null;
        } else {
            $horarioDia = $trabajador->horario ? $trabajador->horario->dias->where('dia_semana', $diaSemana)->first() : null;
        }

        if ($horarioDia && $horarioDia->hora_salida) {
            $hSalidaReal = Carbon::createFromFormat('H:i', $horaRealStr);
            $hSalidaEsperada = Carbon::parse($horarioDia->hora_salida);

            if ($hSalidaReal->greaterThan($hSalidaEsperada)) {
                $diferencia = $hSalidaEsperada->diffInMinutes($hSalidaReal);
                if ($diferencia > 10) {
                    $minutosExtras = $diferencia;
                    $hSalidaCalculada = $horaRealStr;
                } else {
                    $hSalidaCalculada = substr($horarioDia->hora_salida, 0, 5);
                }
            } else {
                $hSalidaCalculada = substr($horarioDia->hora_salida, 0, 5);
            }
        }

        $marcaHoy->update([
            'hora_salida' => $horaRealStr,
            'hora_salida_calculada' => $hSalidaCalculada,
            'minutos_extras' => $minutosExtras,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Salida registrada ($horaRealStr)",
            'data' => [
                'trabajador' => $trabajador->nombres.' '.$trabajador->apellidos,
                'hora' => $horaRealStr,
                'tipo' => 'SALIDA',
            ],
        ], 200);
    }

    // Endpoint para generar historial aleatorio
    public function generarHistorial(Request $request)
    {
        abort_unless((bool) config('services.reloj.enable_historial_generator'), 403, 'Generador de historial deshabilitado.');

        $this->authorizeRelojRequest($request);

        $trabajadores = Trabajador::with('horario.dias')->where('estado', true)->get();
        if ($trabajadores->count() === 0) {
            return response()->json(['success' => false, 'message' => 'No hay trabajadores activos.'], 400);
        }

        $mes = Carbon::now()->startOfMonth();
        $hoy = Carbon::now();
        $totalGeneradas = 0;

        foreach ($trabajadores as $t) {
            if (! $t->horario) {
                continue;
            }

            $currentDate = clone $mes;

            while ($currentDate->lte($hoy)) {
                $diaSemana = $currentDate->dayOfWeekIso;
                $fechaStr = $currentDate->toDateString();

                // Si es día de descanso designado, generamos marca de descanso y saltamos la lógica de asistencia normal
                if ($t->dia_descanso && $diaSemana == $t->dia_descanso) {
                    $existe = Marca::where('trabajador_id', $t->id)->where('fecha', $fechaStr)->exists();
                    if (! $existe) {
                        Marca::create([
                            'trabajador_id' => $t->id,
                            'fecha' => $fechaStr,
                            'estado_asistencia' => 'Día de Descanso',
                        ]);
                    }
                    $currentDate->addDay();

                    continue;
                }

                $horarioDia = $t->horario->dias->where('dia_semana', $diaSemana)->first();

                if ($horarioDia && $horarioDia->hora_entrada) {
                    // Hay turno este día
                    $existe = Marca::where('trabajador_id', $t->id)->where('fecha', $fechaStr)->exists();

                    if (! $existe) {
                        // 90% asiste, 10% falta
                        if (rand(1, 100) > 10) {
                            $horaEntradaEsp = Carbon::parse($horarioDia->hora_entrada);
                            $horaSalidaEsp = Carbon::parse($horarioDia->hora_salida);

                            // Variación Entrada
                            $probIngreso = rand(1, 100);
                            $minVariacion = 0;
                            if ($probIngreso <= 70) {
                                $minVariacion = -rand(0, 15); // Llega temprano
                            } elseif ($probIngreso <= 90) {
                                $minVariacion = rand(1, 10); // Tolerancia
                            } else {
                                $minVariacion = rand(11, 30); // Tardanza
                            }

                            $horaIngresoReal = (clone $horaEntradaEsp)->addMinutes($minVariacion);
                            $this->procesarEntrada($t, $fechaStr, $horaIngresoReal->format('H:i'));

                            // Variación Salida
                            $marcaCreada = Marca::where('trabajador_id', $t->id)->where('fecha', $fechaStr)->first();
                            if ($marcaCreada) {
                                $probSalida = rand(1, 100);
                                $minVariacionSalida = ($probSalida <= 80) ? rand(0, 10) : rand(11, 60);
                                $horaSalidaReal = (clone $horaSalidaEsp)->addMinutes($minVariacionSalida);

                                $this->procesarSalida($marcaCreada, $t, $fechaStr, $horaSalidaReal->format('H:i'));
                            }
                            $totalGeneradas++;
                        } else {
                            // Falta
                            Marca::create([
                                'trabajador_id' => $t->id,
                                'fecha' => $fechaStr,
                                'estado_asistencia' => 'Faltó',
                            ]);
                        }
                    }
                }
                $currentDate->addDay();
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Se han generado $totalGeneradas días trabajados con sus marcas.",
        ], 200);
    }

    private function authorizeRelojRequest(Request $request): void
    {
        $configuredToken = config('services.reloj.api_token');

        if (! $configuredToken) {
            abort_if(App::isProduction(), 500, 'RELOJ_API_TOKEN no está configurado.');

            return;
        }

        $providedToken = $request->bearerToken() ?: $request->header('X-Reloj-Token');

        abort_unless(
            is_string($providedToken) && hash_equals((string) $configuredToken, $providedToken),
            401,
            'Token de reloj inválido.'
        );
    }
}
