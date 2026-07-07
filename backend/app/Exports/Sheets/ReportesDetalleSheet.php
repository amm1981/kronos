<?php

namespace App\Exports\Sheets;

use App\Models\Marca;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Table;
use PhpOffice\PhpSpreadsheet\Worksheet\Table\TableStyle;
use Carbon\Carbon;

class ReportesDetalleSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithEvents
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
        return Marca::with(['trabajador.sede', 'trabajador.area'])
            ->whereIn('trabajador_id', $this->trabajadoresIds)
            ->whereBetween('fecha', [$this->inicioMes, $this->finMes])
            ->orderBy('fecha')
            ->get();
    }

    public function headings(): array
    {
        return [
            'FECHA',
            'DNI',
            'Apellidos y Nombres',
            'Sede',
            'Área',
            'Marcador',
            'H. ING. REAL',
            'H. ING. CALC.',
            'H. SAL. REAL',
            'H. SAL. CALC.',
            'Horas Efectivas'
        ];
    }

    public function map($marca): array
    {
        $trabajador = $marca->trabajador;
        $horasEfectivas = '';

        if ($marca->hora_entrada && $marca->hora_salida) {
            // Utilizamos la lógica más estándar para horas efectivas, asumiendo la diferencia entre salida real y entrada calculada
            // o simplemente salida - entrada. Usaremos salida real vs entrada calculada si ambas existen, de lo contrario reales.
            $entrada = $marca->hora_entrada_calculada && $marca->hora_entrada_calculada > $marca->hora_entrada ? $marca->hora_entrada_calculada : $marca->hora_entrada;
            $salida = $marca->hora_salida_calculada && $marca->hora_salida_calculada < $marca->hora_salida ? $marca->hora_salida_calculada : $marca->hora_salida;
            
            try {
                $e = Carbon::parse($entrada);
                $s = Carbon::parse($salida);
                
                // Si la salida es al día siguiente (turno noche)
                if ($s < $e) {
                    $s->addDay();
                }
                
                $diff = $s->diffInMinutes($e);
                $horas = floor($diff / 60);
                $minutos = $diff % 60;
                $horasEfectivas = sprintf('%d:%02d', $horas, $minutos);
            } catch (\Exception $ex) {
                $horasEfectivas = '';
            }
        }

        return [
            Carbon::parse($marca->fecha)->format('d/m/Y'),
            $trabajador->dni ?? '',
            ($trabajador->apellidos ?? '') . ' ' . ($trabajador->nombres ?? ''),
            $trabajador->sede->nombre ?? '',
            $trabajador->area->nombre ?? '',
            'Central', // Marcador por defecto
            $marca->hora_entrada ? Carbon::parse($marca->hora_entrada)->format('H:i') : '',
            $marca->hora_entrada_calculada ? Carbon::parse($marca->hora_entrada_calculada)->format('H:i') : '',
            $marca->hora_salida ? Carbon::parse($marca->hora_salida)->format('H:i') : '',
            $marca->hora_salida_calculada ? Carbon::parse($marca->hora_salida_calculada)->format('H:i') : '',
            $horasEfectivas,
        ];
    }

    public function title(): string
    {
        return 'Detalle';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $highestRow = $event->sheet->getHighestRow();
                $highestColumn = $event->sheet->getHighestColumn();
                $range = 'A1:' . $highestColumn . $highestRow;
                
                $table = new Table();
                $table->setName('TablaDetalle');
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
