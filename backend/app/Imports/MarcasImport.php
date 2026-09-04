<?php

namespace App\Imports;

use App\Models\Marca;
use App\Models\Trabajador;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class MarcasImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    private $trabajadoresByDni;
    private $trabajadoresByCodigo;

    public int $filasProcesadas = 0;
    public int $filasExitosas = 0;
    public array $errores = [];

    public function __construct($trabajadores = null)
    {
        // Precargar trabajadores con sus horarios para búsquedas O(1) en memoria
        if ($trabajadores !== null) {
            $todos = collect($trabajadores);
        } else {
            try {
                $todos = Trabajador::with('horario.dias')->get();
            } catch (\Throwable $e) {
                $todos = collect();
            }
        }

        $this->trabajadoresByDni = $todos->filter(fn($t) => !empty($t->dni))
            ->keyBy(fn($t) => trim((string)$t->dni));

        $this->trabajadoresByCodigo = $todos->filter(fn($t) => !empty($t->codigo))
            ->keyBy(fn($t) => trim((string)$t->codigo));
    }

    public function collection(Collection $rows)
    {
        $filaNumero = 1; // Encabezado es fila 1

        foreach ($rows as $row) {
            $filaNumero++;

            // Extraer identificador
            $dni = trim((string)($row['dni'] ?? $row['documento'] ?? ''));
            $codigo = trim((string)($row['codigo'] ?? $row['codigo_sap'] ?? ''));

            // Si toda la fila está vacía, omitir silenciosamente
            if (empty($dni) && empty($codigo) && empty($row['fecha']) && empty($row['hora_entrada'])) {
                continue;
            }

            $this->filasProcesadas++;

            // Buscar trabajador por DNI o código
            $trabajador = null;
            if (!empty($dni) && isset($this->trabajadoresByDni[$dni])) {
                $trabajador = $this->trabajadoresByDni[$dni];
            } elseif (!empty($codigo) && isset($this->trabajadoresByCodigo[$codigo])) {
                $trabajador = $this->trabajadoresByCodigo[$codigo];
            }

            if (!$trabajador) {
                $idBuscado = $dni ?: $codigo ?: 'desconocido';
                $this->errores[] = "Fila {$filaNumero}: No se encontró ningún trabajador con DNI/Código '{$idBuscado}'.";
                continue;
            }

            // Normalizar fecha (prioridad absoluta a formato dd/mm/yyyy)
            $fechaRaw = $row['fecha'] ?? $row['fecha_dd_mm_yyyy'] ?? null;
            $fechaNormalizada = $this->transformDate($fechaRaw);

            if (!$fechaNormalizada) {
                $this->errores[] = "Fila {$filaNumero} ({$trabajador->apellidos}): Fecha inválida '{$fechaRaw}'. Se requiere formato dd/mm/yyyy (ej. 04/09/2026).";
                continue;
            }

            // Normalizar horas
            $horaEntradaRaw = $row['hora_entrada'] ?? $row['ingreso'] ?? $row['entrada'] ?? null;
            $horaEntrada = $this->transformTime($horaEntradaRaw);

            if (!$horaEntrada) {
                $this->errores[] = "Fila {$filaNumero} ({$trabajador->apellidos}): Hora de entrada inválida o vacía '{$horaEntradaRaw}'. Formato esperado HH:mm (ej. 08:00).";
                continue;
            }

            $horaSalidaRaw = $row['hora_salida'] ?? $row['salida'] ?? null;
            $horaSalida = $this->transformTime($horaSalidaRaw);

            $observacion = trim((string)($row['observacion'] ?? $row['observaciones'] ?? ''));

            // Lógica de cálculo de Asistencia
            $minutosTardanza = 0;
            $minutosExtras = 0;
            $estado = 'Asistió';
            $hEntradaCalculada = null;
            $hSalidaCalculada = null;

            if ($trabajador->horario) {
                $diaSemana = Carbon::parse($fechaNormalizada)->dayOfWeekIso; // 1 (Lun) a 7 (Dom)

                if ($trabajador->dia_descanso && $diaSemana == $trabajador->dia_descanso) {
                    $horarioDia = null;
                } else {
                    $horarioDia = $trabajador->horario->dias->where('dia_semana', $diaSemana)->first();
                }

                if ($horarioDia && $horarioDia->hora_entrada) {
                    $hEntradaReal = Carbon::createFromFormat('H:i', $horaEntrada);
                    $hEntradaEsperada = Carbon::parse($horarioDia->hora_entrada);

                    // Tolerancia de Ingreso (10 minutos)
                    if ($hEntradaReal->greaterThan($hEntradaEsperada)) {
                        $diferenciaIngreso = $hEntradaEsperada->diffInMinutes($hEntradaReal);
                        if ($diferenciaIngreso > 10) {
                            $minutosTardanza = $diferenciaIngreso;
                            $estado = 'Tardanza';
                            $hEntradaCalculada = $horaEntrada; // Pierde tolerancia
                        } else {
                            $hEntradaCalculada = substr($horarioDia->hora_entrada, 0, 5); // Aplica tolerancia
                        }
                    } else {
                        // Llegó puntual o antes
                        $hEntradaCalculada = substr($horarioDia->hora_entrada, 0, 5);
                    }

                    // Tolerancia de Salida (10 minutos)
                    if ($horaSalida && $horarioDia->hora_salida) {
                        $hSalidaReal = Carbon::createFromFormat('H:i', $horaSalida);
                        $hSalidaEsperada = Carbon::parse($horarioDia->hora_salida);

                        if ($hSalidaReal->greaterThan($hSalidaEsperada)) {
                            $diferenciaSalida = $hSalidaEsperada->diffInMinutes($hSalidaReal);
                            if ($diferenciaSalida > 10) {
                                $minutosExtras = $diferenciaSalida;
                                $hSalidaCalculada = $horaSalida; // Pierde tolerancia
                            } else {
                                $hSalidaCalculada = substr($horarioDia->hora_salida, 0, 5); // Aplica tolerancia
                            }
                        } else {
                            $hSalidaCalculada = substr($horarioDia->hora_salida, 0, 5);
                        }
                    }
                } else {
                    if ($trabajador->dia_descanso && $diaSemana == $trabajador->dia_descanso) {
                        $estado = 'Trabajó en Día de Descanso';
                    } else {
                        $estado = 'Día Libre Trabajado';
                    }
                    $hEntradaCalculada = $horaEntrada;
                    $hSalidaCalculada = $horaSalida;
                }
            }

            // Actualizar o crear registro para no duplicar marcas de una misma fecha
            Marca::updateOrCreate(
                [
                    'trabajador_id' => $trabajador->id,
                    'fecha' => $fechaNormalizada,
                ],
                [
                    'hora_entrada' => $horaEntrada,
                    'hora_entrada_calculada' => $hEntradaCalculada,
                    'hora_salida' => $horaSalida ?: null,
                    'hora_salida_calculada' => $hSalidaCalculada ?: null,
                    'minutos_tardanza' => $minutosTardanza,
                    'minutos_extras' => $minutosExtras,
                    'estado_asistencia' => $estado,
                    'observacion' => $observacion ?: 'Carga Masiva Excel',
                ]
            );

            $this->filasExitosas++;
        }
    }

    public function chunkSize(): int
    {
        return 500;
    }

    /**
     * Normaliza la fecha a formato estándar Y-m-d, priorizando formato dd/mm/yyyy
     */
    public function transformDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        // Si es un número serial de fecha en Excel
        if (is_numeric($value)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Throwable $e) {}
        }

        $trimmed = trim((string)$value);

        // Prioridad 1: Formato dd/mm/yyyy o dd-mm-yyyy explícito
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $trimmed, $matches)) {
            $dia = (int)$matches[1];
            $mes = (int)$matches[2];
            $anio = (int)$matches[3];

            if (checkdate($mes, $dia, $anio)) {
                return sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
            }
            return null; // Día o mes fuera de rango en calendario real
        }

        // Prioridad 2: Formato ISO YYYY-mm-dd o YYYY/mm/dd
        if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $trimmed, $matches)) {
            $anio = (int)$matches[1];
            $mes = (int)$matches[2];
            $dia = (int)$matches[3];

            if (checkdate($mes, $dia, $anio)) {
                return sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
            }
            return null; // Día o mes fuera de rango
        }

        // Prioridad 3: Carbon explícito d/m/Y
        try {
            return Carbon::createFromFormat('d/m/Y', $trimmed)->format('Y-m-d');
        } catch (\Throwable $e) {}

        // Fallback genérico Carbon
        try {
            return Carbon::parse($trimmed)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Normaliza la hora a formato HH:mm (24 horas)
     */
    public function transformTime($value): ?string
    {
        if ($value === null || trim((string)$value) === '') {
            return null;
        }

        // Si es una fracción decimal de Excel (ej: 0.33333 = 08:00)
        if (is_numeric($value) && $value >= 0 && $value < 1) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('H:i');
            } catch (\Throwable $e) {}
        }

        $trimmed = trim((string)$value);

        // Formato H:i o H:i:s
        if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $trimmed, $matches)) {
            $h = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $m = $matches[2];
            return "{$h}:{$m}";
        }

        // AM/PM o texto
        try {
            return Carbon::parse($trimmed)->format('H:i');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
