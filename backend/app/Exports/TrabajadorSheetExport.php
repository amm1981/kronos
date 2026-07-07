<?php

namespace App\Exports;

use App\Models\Trabajador;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TrabajadorSheetExport implements FromView, WithTitle, WithStyles, WithDrawings
{
    private $trabajadorId;
    private $inicioMes;
    private $finMes;
    private $trabajador;

    public function __construct($trabajadorId, $inicioMes, $finMes)
    {
        $this->trabajadorId = $trabajadorId;
        $this->inicioMes = $inicioMes;
        $this->finMes = $finMes;
        
        $this->trabajador = Trabajador::with(['marcas' => function($q) {
            $q->whereBetween('fecha', [$this->inicioMes, $this->finMes]);
        }])->findOrFail($this->trabajadorId);
    }

    public function view(): View
    {
        $mesNombre = Carbon::parse($this->inicioMes)->locale('es')->shortMonthName;
        $anio = Carbon::parse($this->inicioMes)->format('y');
        $periodo = ucfirst($mesNombre) . '-' . $anio; // Ej: Dic-25
        
        $inicio = Carbon::parse($this->inicioMes);
        $fin = Carbon::parse($this->finMes);
        
        $fechas = [];
        $current = $inicio->copy();
        while($current <= $fin) {
            $fechas[] = $current->format('Y-m-d');
            $current->addDay();
        }
        
        $marcasDic = [];
        foreach ($this->trabajador->marcas as $marca) {
            $marcasDic[$marca->fecha] = $marca;
        }

        return view('exports.trabajador-individual', [
            'trabajador' => $this->trabajador,
            'periodo' => $periodo,
            'fechas' => $fechas,
            'marcas' => $marcasDic
        ]);
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('Diamond Bridge Logo');
        $drawing->setPath(public_path('logo_diamond_bridge.jpeg'));
        $drawing->setHeight(75);
        $drawing->setOffsetX(15);
        $drawing->setOffsetY(5);
        $drawing->setCoordinates('E1');

        return $drawing;
    }

    public function title(): string
    {
        // El nombre de la hoja no puede exceder 31 caracteres
        return substr($this->trabajador->dni . ' - ' . $this->trabajador->apellidos, 0, 31);
    }

    public function styles(Worksheet $sheet)
    {
        // Ajustar anchos de columnas
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(35);

        // Ocultar líneas de cuadrícula para que parezca un formato
        $sheet->setShowGridlines(false);

        return [];
    }
}
