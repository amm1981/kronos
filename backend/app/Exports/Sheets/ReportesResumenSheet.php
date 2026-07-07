<?php

namespace App\Exports\Sheets;

use App\Models\Trabajador;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Table;
use PhpOffice\PhpSpreadsheet\Worksheet\Table\TableStyle;

class ReportesResumenSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithEvents
{
    protected $trabajadoresIds;
    protected $inicioMes;
    protected $finMes;

    public function __construct($trabajadoresIds, $inicioMes, $finMes)
    {
        $this->trabajadoresIds = $trabajadoresIds;
        $this->inicioMes = $inicioMes;
        $this->finMes = $finMes;
    }

    public function collection()
    {
        return Trabajador::with(['sede', 'area', 'tipoTrabajador', 'horario'])
            ->whereIn('id', $this->trabajadoresIds)
            ->orderBy('apellidos')
            ->get();
    }

    public function headings(): array
    {
        return [
            'DNI',
            'CODIGO SAP',
            'NOMBRES',
            'APELLIDOS',
            'SEDE',
            'AREA',
            'TIPO TRABAJADOR',
            'TIPO DE HORARIO',
            'FECHA DE INGRESO',
            'FECHA DE CESE',
            'ESTADO'
        ];
    }

    public function map($trabajador): array
    {
        $estado = 'Activo';
        if (!empty($trabajador->fecha_cese)) {
            // "Si fecha_cese > Fecha ingreso = Cesado"
            // "Si fecha_cese < Fecha ingreso = Activo"
            if (!empty($trabajador->fecha_ingreso) && $trabajador->fecha_cese > $trabajador->fecha_ingreso) {
                $estado = 'Cesado';
            } else {
                $estado = 'Activo';
            }
        }

        return [
            $trabajador->dni,
            $trabajador->codigo,
            $trabajador->nombres,
            $trabajador->apellidos,
            $trabajador->sede->nombre ?? '',
            $trabajador->area->nombre ?? '',
            $trabajador->tipoTrabajador->nombre ?? '',
            $trabajador->horario->nombre ?? '',
            $trabajador->fecha_ingreso,
            $trabajador->fecha_cese,
            $estado,
        ];
    }

    public function title(): string
    {
        return 'Resumen';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $highestRow = $event->sheet->getHighestRow();
                $highestColumn = $event->sheet->getHighestColumn();
                $range = 'A1:' . $highestColumn . $highestRow;
                
                // Formato de tabla
                $table = new Table();
                $table->setName('TablaResumen');
                $table->setRange($range);
                
                $tableStyle = new TableStyle();
                $tableStyle->setTheme(TableStyle::TABLE_STYLE_MEDIUM2);
                $tableStyle->setShowRowStripes(true);
                $table->setStyle($tableStyle);
                
                $event->sheet->addTable($table);
            },
        ];
    }
}
