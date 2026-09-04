<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Exports\MarcasTemplateExport;
use App\Imports\MarcasImport;

class MarcasBulkTest extends TestCase
{
    public function test_template_export_structure(): void
    {
        $export = new MarcasTemplateExport();
        $headings = $export->headings();
        $rows = $export->array();
        $formats = $export->columnFormats();

        $this->assertEquals(['dni', 'fecha', 'hora_entrada', 'hora_salida', 'observacion'], $headings);
        $this->assertNotEmpty($rows);
        $this->assertEquals('04/09/2026', $rows[0][1]); // Fecha normalizada dd/mm/yyyy
        $this->assertEquals('08:00', $rows[0][2]);
        $this->assertArrayHasKey('B', $formats);
    }

    public function test_date_normalization_dd_mm_yyyy(): void
    {
        $importer = new MarcasImport();

        // Formatos estándar dd/mm/yyyy requeridos
        $this->assertEquals('2026-09-04', $importer->transformDate('04/09/2026'));
        $this->assertEquals('2026-01-15', $importer->transformDate('15/01/2026'));
        $this->assertEquals('2026-12-31', $importer->transformDate('31/12/2026'));
        $this->assertEquals('2026-05-01', $importer->transformDate('01-05-2026'));

        // Formato numérico serial de Excel
        // 45539 en Excel corresponde a 2024-09-04
        $this->assertEquals('2024-09-04', $importer->transformDate(45539));

        // Fechas inválidas
        $this->assertNull($importer->transformDate('32/01/2026'));
        $this->assertNull($importer->transformDate('fecha_invalida'));
        $this->assertNull($importer->transformDate(''));
        $this->assertNull($importer->transformDate(null));
    }

    public function test_time_normalization(): void
    {
        $importer = new MarcasImport();

        $this->assertEquals('08:00', $importer->transformTime('08:00'));
        $this->assertEquals('08:00', $importer->transformTime('08:00:00'));
        $this->assertEquals('08:30', $importer->transformTime('8:30'));
        $this->assertEquals('17:45', $importer->transformTime('17:45'));
        $this->assertEquals('17:30', $importer->transformTime('05:30 PM'));

        // Nulos o vacíos
        $this->assertNull($importer->transformTime(''));
        $this->assertNull($importer->transformTime(null));
    }

    public function test_collection_handles_unknown_dni_and_invalid_date(): void
    {
        $importer = new MarcasImport(collect([]));

        $rows = collect([
            [
                'dni' => '99999999',
                'fecha' => '04/09/2026',
                'hora_entrada' => '08:00',
                'hora_salida' => '17:00',
                'observacion' => '',
            ],
            [
                'dni' => '',
                'fecha' => '',
                'hora_entrada' => '',
            ],
        ]);

        $importer->collection($rows);

        $this->assertEquals(1, $importer->filasProcesadas);
        $this->assertEquals(0, $importer->filasExitosas);
        $this->assertCount(1, $importer->errores);
        $this->assertStringContainsString("No se encontró ningún trabajador con DNI/Código '99999999'", $importer->errores[0]);
    }
}
