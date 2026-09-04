<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Trabajador;
use App\Models\Horario;
use App\Models\HorarioDia;
use App\Models\Marca;
use App\Imports\MarcasImport;
use Livewire\Livewire;
use App\Livewire\MarcasManager;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;

class MarcasBulkFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_processes_and_calculates_attendance_correctly(): void
    {
        // 1. Crear horario de Lunes a Viernes 08:00 a 17:00
        $horario = Horario::create([
            'nombre' => 'Horario Prueba',
        ]);

        // 2026-09-04 es Viernes (dayOfWeekIso = 5)
        HorarioDia::create([
            'horario_id' => $horario->id,
            'dia_semana' => 5, // Viernes
            'hora_entrada' => '08:00:00',
            'hora_salida' => '17:00:00',
        ]);

        // 2. Crear trabajador
        $trabajador = Trabajador::create([
            'codigo' => 'EMP001',
            'dni' => '12345678',
            'nombres' => 'Carlos',
            'apellidos' => 'Gomez',
            'fecha_ingreso' => '2025-01-01',
            'horario_id' => $horario->id,
            'estado' => true,
        ]);

        // 3. Simular importación de marca con fecha en formato dd/mm/yyyy
        // Caso A: Ingreso a las 08:08 (dentro de tolerancia 10m) => Asistió, minutos_tardanza = 0
        $importer = new MarcasImport();
        $rows = collect([
            [
                'dni' => '12345678',
                'fecha' => '04/09/2026', // dd/mm/yyyy
                'hora_entrada' => '08:08',
                'hora_salida' => '17:05',
                'observacion' => 'Carga de prueba puntual',
            ]
        ]);

        $importer->collection($rows);

        $this->assertEquals(1, $importer->filasExitosas);
        $this->assertCount(0, $importer->errores);

        // Verificar registro en base de datos
        $marca = Marca::where('trabajador_id', $trabajador->id)->first();
        $this->assertNotNull($marca);
        $this->assertEquals('2026-09-04', $marca->fecha); // Normalizada a Y-m-d en BD
        $this->assertEquals('08:08', $marca->hora_entrada);
        $this->assertEquals('08:00', $marca->hora_entrada_calculada); // Aplicó tolerancia
        $this->assertEquals('17:05', $marca->hora_salida);
        $this->assertEquals(0, $marca->minutos_tardanza);
        $this->assertEquals('Asistió', $marca->estado_asistencia);

        // Caso B: Actualización (misma fecha pero tardanza > 10m: 08:25)
        $rowsTardanza = collect([
            [
                'dni' => '12345678',
                'fecha' => '04/09/2026', // Misma fecha, actualiza
                'hora_entrada' => '08:25',
                'hora_salida' => '17:30',
                'observacion' => 'Actualizado con tardanza y horas extras',
            ]
        ]);

        $importer2 = new MarcasImport();
        $importer2->collection($rowsTardanza);

        $this->assertEquals(1, Marca::where('trabajador_id', $trabajador->id)->count()); // No duplicó
        $marcaActualizada = Marca::where('trabajador_id', $trabajador->id)->first();
        $this->assertEquals('08:25', $marcaActualizada->hora_entrada);
        $this->assertEquals(25, $marcaActualizada->minutos_tardanza);
        $this->assertEquals('Tardanza', $marcaActualizada->estado_asistencia);
        $this->assertEquals(30, $marcaActualizada->minutos_extras);
    }

    public function test_livewire_marcas_manager_can_download_template(): void
    {
        Permission::firstOrCreate(['name' => 'ver marcas', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'crear marcas', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->givePermissionTo(['ver marcas', 'crear marcas']);

        Livewire::actingAs($user)
            ->test(MarcasManager::class)
            ->call('downloadTemplate')
            ->assertFileDownloaded('plantilla_marcas.xlsx');
    }
}
