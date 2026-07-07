<?php

namespace App\Imports;

use App\Models\Trabajador;
use App\Models\Sede;
use App\Models\Area;
use App\Models\TipoTrabajador;
use App\Models\Horario;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Carbon\Carbon;

class TrabajadoresImport implements ToModel, WithHeadingRow, WithChunkReading
{
    private $sedes;
    private $areas;
    private $tipos;
    private $horarios;

    public function __construct()
    {
        // Cargar todos los catálogos en memoria una sola vez
        // Esto evita hacer 4 consultas a la base de datos por cada fila del Excel.
        $this->sedes = Sede::pluck('id', 'nombre')->mapWithKeys(function ($item, $key) {
            return [strtolower(trim($key)) => $item];
        })->toArray();
        
        $this->areas = Area::pluck('id', 'nombre')->mapWithKeys(function ($item, $key) {
            return [strtolower(trim($key)) => $item];
        })->toArray();
        
        $this->tipos = TipoTrabajador::pluck('id', 'nombre')->mapWithKeys(function ($item, $key) {
            return [strtolower(trim($key)) => $item];
        })->toArray();
        
        $this->horarios = Horario::pluck('id', 'nombre')->mapWithKeys(function ($item, $key) {
            return [strtolower(trim($key)) => $item];
        })->toArray();
    }

    public function model(array $row)
    {
        if (!isset($row['dni']) || empty($row['dni'])) {
            return null;
        }

        // Búsqueda en memoria O(1) usando los arrays cacheados
        $sedeName = strtolower(trim($row['sede'] ?? ''));
        $areaName = strtolower(trim($row['area'] ?? ''));
        $tipoName = strtolower(trim($row['tipo_trabajador'] ?? ''));
        $horarioName = strtolower(trim($row['horario_asignado'] ?? ''));

        $sedeId = $this->sedes[$sedeName] ?? null;
        $areaId = $this->areas[$areaName] ?? null;
        $tipoId = $this->tipos[$tipoName] ?? null;
        $horarioId = $this->horarios[$horarioName] ?? null;

        $fechaIngreso = $this->transformDate($row['fecha_ingreso'] ?? null);
        $fechaCese = $this->transformDate($row['fecha_cese'] ?? null);

        return Trabajador::updateOrCreate(
            ['dni' => $row['dni']],
            [
                'codigo' => $row['codigo_sap'] ?? $row['dni'],
                'apellidos' => $row['apellidos'] ?? '',
                'nombres' => $row['nombres'] ?? '',
                'fecha_ingreso' => $fechaIngreso ?? now()->toDateString(),
                'fecha_cese' => $fechaCese,
                'sede_id' => $sedeId,
                'area_id' => $areaId,
                'tipo_trabajador_id' => $tipoId,
                'horario_id' => $horarioId,
                'estado' => (strtolower($row['estado'] ?? '') === 'activo' || empty($row['estado']) && empty($fechaCese)) ? true : false,
            ]
        );
    }

    public function chunkSize(): int
    {
        // Leer el Excel en fragmentos de 500 filas para no saturar la RAM
        return 500;
    }

    private function transformDate($value)
    {
        if (!$value) return null;
        if (is_numeric($value)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
        }
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
