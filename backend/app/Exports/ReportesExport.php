<?php

namespace App\Exports;

use App\Models\Trabajador;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\Exportable;
use App\Exports\Sheets\ReportesResumenSheet;
use App\Exports\Sheets\ReportesDetalleSheet;

class ReportesExport implements WithMultipleSheets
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

    public function sheets(): array
    {
        return [
            new ReportesResumenSheet($this->trabajadoresIds, $this->inicioMes, $this->finMes),
            new ReportesDetalleSheet($this->trabajadoresIds, $this->inicioMes, $this->finMes),
        ];
    }
}
