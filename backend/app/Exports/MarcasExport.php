<?php

namespace App\Exports;

use App\Models\Marca;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MarcasExport implements FromCollection, WithHeadings, WithMapping
{
    protected $fechaInicio, $fechaFin, $estado, $search;

    public function __construct($fechaInicio, $fechaFin, $estado, $search)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->estado = $estado;
        $this->search = $search;
    }

    public function collection()
    {
        $query = Marca::with(['trabajador.gerencia', 'trabajador.area', 'trabajador.horario'])
            ->whereHas('trabajador', function($q) {
                $q->where('nombres', 'like', '%' . $this->search . '%')
                  ->orWhere('apellidos', 'like', '%' . $this->search . '%')
                  ->orWhere('dni', 'like', '%' . $this->search . '%');
            });

        if ($this->fechaInicio) {
            $query->where('fecha', '>=', $this->fechaInicio);
        }
        if ($this->fechaFin) {
            $query->where('fecha', '<=', $this->fechaFin);
        }
        if ($this->estado) {
            $query->where('estado_asistencia', $this->estado);
        }

        return $query->orderBy('fecha', 'asc')->orderBy('hora_entrada', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'Fecha', 'Código SAP', 'DNI', 'Apellidos y Nombres', 
            'Gerencia', 'Área', 'Horario Asignado',
            'Hora Ingreso', 'Hora Salida', 'Min. Tardanza', 'Min. Extras',
            'Estado Asistencia', 'Observaciones'
        ];
    }

    public function map($marca): array
    {
        return [
            $marca->fecha,
            $marca->trabajador->codigo ?? '',
            $marca->trabajador->dni ?? '',
            ($marca->trabajador->apellidos ?? '') . ', ' . ($marca->trabajador->nombres ?? ''),
            $marca->trabajador->gerencia->nombre ?? '',
            $marca->trabajador->area->nombre ?? '',
            $marca->trabajador->horario->nombre ?? '',
            $marca->hora_entrada,
            $marca->hora_salida,
            $marca->minutos_tardanza,
            $marca->minutos_extras,
            $marca->estado_asistencia,
            $marca->observacion,
        ];
    }
}
