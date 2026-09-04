<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Marca;
use App\Models\Trabajador;
use App\Exports\MarcasExport;
use App\Exports\MarcasTemplateExport;
use App\Imports\MarcasImport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class MarcasManager extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $fechaRango = '';
    public $filtroEstado = '';
    
    public $marcaId, $trabajador_id, $fecha, $hora_entrada, $hora_salida, $observacion;
    public $isModalOpen = false;

    // Propiedades de importación masiva
    public $isImportModalOpen = false;
    public $archivoExcel;
    public $importResult = null;

    protected $rules = [
        'trabajador_id' => 'required|exists:trabajadors,id',
        'fecha' => 'required|date',
        'hora_entrada' => 'required|date_format:H:i',
        'hora_salida' => 'nullable|date_format:H:i',
        'observacion' => 'nullable|string|max:255',
    ];

    public function mount()
    {
        $inicio = Carbon::now()->startOfMonth()->toDateString();
        $fin = Carbon::now()->endOfMonth()->toDateString();
        $this->fechaRango = $inicio . ' to ' . $fin;
    }

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFechaRango() { $this->resetPage(); }
    public function updatingFiltroEstado() { $this->resetPage(); }

    private function getRangoFechas()
    {
        $separador = str_contains($this->fechaRango, ' a ') ? ' a ' : ' to ';
        
        if (str_contains($this->fechaRango, $separador)) {
            $parts = explode($separador, $this->fechaRango);
            return [Carbon::parse($parts[0])->toDateString(), Carbon::parse($parts[1])->toDateString()];
        }
        return [Carbon::parse($this->fechaRango)->toDateString(), Carbon::parse($this->fechaRango)->toDateString()];
    }

    public function render()
    {
        $query = Marca::with(['trabajador.sede', 'trabajador.area', 'trabajador.horario.dias'])
            ->whereHas('trabajador', function($q) {
                $q->where('nombres', 'like', '%' . $this->search . '%')
                  ->orWhere('apellidos', 'like', '%' . $this->search . '%')
                  ->orWhere('dni', 'like', '%' . $this->search . '%');
            });

        [$inicio, $fin] = $this->getRangoFechas();

        if ($inicio && $fin) {
            $query->whereBetween('fecha', [$inicio, $fin]);
        }
        
        if ($this->filtroEstado) {
            $query->where('estado_asistencia', $this->filtroEstado);
        }

        $marcas = $query->orderBy('fecha', 'desc')->orderBy('hora_entrada', 'desc')->paginate(15);
        $trabajadores = Trabajador::where('estado', true)->orderBy('apellidos')->get();

        return view('livewire.marcas-manager', [
            'marcas' => $marcas,
            'trabajadores' => $trabajadores,
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->fecha = Carbon::now()->toDateString();
        $this->openModal();
    }

    public function openModal() { $this->isModalOpen = true; }
    public function closeModal() { $this->isModalOpen = false; $this->resetInputFields(); }

    private function resetInputFields()
    {
        $this->marcaId = null;
        $this->trabajador_id = '';
        $this->fecha = '';
        $this->hora_entrada = '';
        $this->hora_salida = '';
        $this->observacion = '';
    }

    public function store()
    {
        $this->validate();

        // Lógica de cálculo de Asistencia
        $trabajador = Trabajador::with('horario.dias')->find($this->trabajador_id);
        
        $minutosTardanza = 0;
        $minutosExtras = 0;
        $estado = 'Asistió'; // Asistió, Tardanza, Falta
        $hEntradaCalculada = null;
        $hSalidaCalculada = null;
        
        if ($trabajador && $trabajador->horario) {
            $diaSemana = Carbon::parse($this->fecha)->dayOfWeekIso; // 1 (Lun) a 7 (Dom)
            
            if ($trabajador->dia_descanso && $diaSemana == $trabajador->dia_descanso) {
                $horarioDia = null;
            } else {
                $horarioDia = $trabajador->horario->dias->where('dia_semana', $diaSemana)->first();
            }
            
            if ($horarioDia && $horarioDia->hora_entrada) {
                $hEntradaReal = Carbon::createFromFormat('H:i', $this->hora_entrada);
                $hEntradaEsperada = Carbon::parse($horarioDia->hora_entrada);
                
                // Lógica Tolerancia Ingreso
                if ($hEntradaReal->greaterThan($hEntradaEsperada)) {
                    $diferenciaIngreso = $hEntradaEsperada->diffInMinutes($hEntradaReal);
                    if ($diferenciaIngreso > 10) {
                        $minutosTardanza = $diferenciaIngreso;
                        $estado = 'Tardanza';
                        $hEntradaCalculada = $this->hora_entrada; // Pierde tolerancia
                    } else {
                        $hEntradaCalculada = substr($horarioDia->hora_entrada, 0, 5); // Aplica tolerancia
                    }
                } else {
                    // Llegó exacto o antes
                    $hEntradaCalculada = substr($horarioDia->hora_entrada, 0, 5);
                }

                // Lógica Tolerancia Salida
                if ($this->hora_salida && $horarioDia->hora_salida) {
                    $hSalidaReal = Carbon::createFromFormat('H:i', $this->hora_salida);
                    $hSalidaEsperada = Carbon::parse($horarioDia->hora_salida);
                    
                    if ($hSalidaReal->greaterThan($hSalidaEsperada)) {
                        $diferenciaSalida = $hSalidaEsperada->diffInMinutes($hSalidaReal);
                        if ($diferenciaSalida > 10) {
                            $minutosExtras = $diferenciaSalida;
                            $hSalidaCalculada = $this->hora_salida; // Pierde tolerancia
                        } else {
                            $hSalidaCalculada = substr($horarioDia->hora_salida, 0, 5); // Aplica tolerancia
                        }
                    } else {
                        // Salió exacto o antes
                        // Nota: Si es necesario penalizar salida temprana se puede hacer aquí, de momento se asume hora esperada
                        $hSalidaCalculada = substr($horarioDia->hora_salida, 0, 5);
                    }
                }
            } else {
                if ($trabajador->dia_descanso && $diaSemana == $trabajador->dia_descanso) {
                    $estado = 'Trabajó en Día de Descanso';
                } else {
                    $estado = 'Día Libre Trabajado';
                }
                $hEntradaCalculada = $this->hora_entrada;
                $hSalidaCalculada = $this->hora_salida;
            }
        }

        Marca::updateOrCreate(['id' => $this->marcaId], [
            'trabajador_id' => $this->trabajador_id,
            'fecha' => $this->fecha,
            'hora_entrada' => $this->hora_entrada,
            'hora_entrada_calculada' => $hEntradaCalculada,
            'hora_salida' => $this->hora_salida ?: null,
            'hora_salida_calculada' => $hSalidaCalculada ?: null,
            'minutos_tardanza' => $minutosTardanza,
            'minutos_extras' => $minutosExtras,
            'estado_asistencia' => $estado,
            'observacion' => $this->observacion,
        ]);

        session()->flash('message', $this->marcaId ? 'Marca actualizada.' : 'Marca registrada.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $this->resetInputFields();
        $marca = Marca::findOrFail($id);
        
        $this->marcaId = $marca->id;
        $this->trabajador_id = $marca->trabajador_id;
        $this->fecha = $marca->fecha;
        $this->hora_entrada = substr($marca->hora_entrada, 0, 5);
        $this->hora_salida = $marca->hora_salida ? substr($marca->hora_salida, 0, 5) : null;
        $this->observacion = $marca->observacion;

        $this->openModal();
    }

    public function delete($id)
    {
        $marca = Marca::findOrFail($id);
        $marca->delete();
        session()->flash('message', 'Marca eliminada.');
    }

    public function exportExcel()
    {
        [$inicio, $fin] = $this->getRangoFechas();
        // Descargaremos el listado actual
        return Excel::download(
            new MarcasExport($inicio, $fin, $this->filtroEstado, $this->search), 
            'marcas_'.date('Ymd_His').'.xlsx'
        );
    }

    public function openImportModal()
    {
        $this->resetImport();
        $this->isImportModalOpen = true;
    }

    public function closeImportModal()
    {
        $this->isImportModalOpen = false;
        $this->resetImport();
    }

    private function resetImport()
    {
        $this->archivoExcel = null;
        $this->importResult = null;
    }

    public function downloadTemplate()
    {
        return Excel::download(new MarcasTemplateExport, 'plantilla_marcas.xlsx');
    }

    public function importExcel()
    {
        $this->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls|max:10240',
        ], [
            'archivoExcel.required' => 'Debe seleccionar un archivo Excel.',
            'archivoExcel.mimes' => 'El archivo debe ser de tipo .xlsx o .xls.',
            'archivoExcel.max' => 'El archivo no debe exceder los 10MB.',
        ]);

        try {
            $importer = new MarcasImport();
            Excel::import($importer, $this->archivoExcel);

            if ($importer->filasExitosas > 0) {
                $mensaje = "Se importaron exitosamente {$importer->filasExitosas} marcas.";
                if (count($importer->errores) > 0) {
                    $mensaje .= " Se encontraron " . count($importer->errores) . " filas con observaciones.";
                }
                session()->flash('message', $mensaje);
            } else {
                if (count($importer->errores) > 0) {
                    session()->flash('error', "No se pudo registrar ninguna marca. Verifique los errores detallados a continuación.");
                } else {
                    session()->flash('error', "El archivo no contenía registros válidos para importar.");
                }
            }

            if (count($importer->errores) > 0) {
                $this->importResult = [
                    'exitosas' => $importer->filasExitosas,
                    'errores' => $importer->errores,
                ];
            } else {
                $this->closeImportModal();
            }

            $this->resetPage();
        } catch (\Exception $e) {
            session()->flash('error', 'Ocurrió un error al procesar el archivo: ' . $e->getMessage());
        }
    }
}
