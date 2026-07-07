<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TrabajadoresTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            [
                '12345678', // dni
                'EMP001', // codigo_sap
                'Juan Perez', // nombres
                'Gomez Silva', // apellidos
                'Sede Central', // sede
                'TI', // area
                'Administrativo', // tipo_trabajador
                'Horario Regular', // horario_asignado
                '2023-01-15', // fecha_ingreso
                '', // fecha_cese
                'Activo', // estado
            ]
        ];
    }

    public function headings(): array
    {
        return [
            'dni',
            'codigo_sap',
            'nombres',
            'apellidos',
            'sede',
            'area',
            'tipo_trabajador',
            'horario_asignado',
            'fecha_ingreso',
            'fecha_cese',
            'estado',
        ];
    }
}
