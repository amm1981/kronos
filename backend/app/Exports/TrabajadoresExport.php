<?php

namespace App\Exports;

use App\Models\Trabajador;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TrabajadoresExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Trabajador::with(['sede', 'area', 'tipoTrabajador', 'horario'])->get();
    }

    public function headings(): array
    {
        return [
            'Código SAP', 'DNI', 'Apellidos', 'Nombres', 
            'Fecha Ingreso', 'Fecha Cese', 'Sede', 'Área',
            'Tipo Trabajador', 'Horario Asignado', 'Estado'
        ];
    }

    public function map($trabajador): array
    {
        return [
            $trabajador->codigo,
            $trabajador->dni,
            $trabajador->apellidos,
            $trabajador->nombres,
            $trabajador->fecha_ingreso,
            $trabajador->fecha_cese,
            $trabajador->sede->nombre ?? '',
            $trabajador->area->nombre ?? '',
            $trabajador->tipoTrabajador->nombre ?? '',
            $trabajador->horario->nombre ?? '',
            $trabajador->estado ? 'Activo' : 'Cesado',
        ];
    }
}
