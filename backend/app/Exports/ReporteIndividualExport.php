<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReporteIndividualExport implements WithMultipleSheets
{
    use Exportable;

    protected $trabajadoresIds;
    protected $inicioMes;
    protected $finMes;

    public function __construct(array $trabajadoresIds, string $inicioMes, string $finMes)
    {
        $this->trabajadoresIds = $trabajadoresIds;
        $this->inicioMes = $inicioMes;
        $this->finMes = $finMes;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->trabajadoresIds as $id) {
            $sheets[] = new TrabajadorSheetExport($id, $this->inicioMes, $this->finMes);
        }

        return $sheets;
    }
}
