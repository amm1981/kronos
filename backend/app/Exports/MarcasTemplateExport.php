<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class MarcasTemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithColumnFormatting, WithStyles
{
    public function array(): array
    {
        return [
            [
                '12345678',          // dni
                '04/09/2026',        // fecha (formato normalizado dd/mm/yyyy)
                '08:00',             // hora_entrada (formato HH:mm)
                '17:00',             // hora_salida (formato HH:mm, opcional)
                'Marca de ejemplo',  // observacion (opcional)
            ],
            [
                '87654321',
                '04/09/2026',
                '08:15',
                '',
                '',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'dni',
            'fecha',
            'hora_entrada',
            'hora_salida',
            'observacion',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT, // DNI como texto para preservar ceros
            'B' => NumberFormat::FORMAT_TEXT, // Fecha normalizada dd/mm/yyyy como texto
            'C' => NumberFormat::FORMAT_TEXT, // Hora entrada
            'D' => NumberFormat::FORMAT_TEXT, // Hora salida
            'E' => NumberFormat::FORMAT_TEXT, // Observación
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F46E5'], // Indigo 600
                ],
            ],
        ];
    }
}
