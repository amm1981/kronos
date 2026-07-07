<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Trabajador;
use App\Models\Sede;
use App\Models\Area;
use App\Models\TipoTrabajador;
use App\Models\Horario;
use Maatwebsite\Excel\Facades\Excel;

class TrabajadoresManager extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $filtroSede = '';
    public $filtroEstado = '1';
    
    public $trabajadorId;
    public $codigo, $nombres, $apellidos, $dni, $fecha_ingreso, $fecha_cese;
    public $sede_id, $area_id, $tipo_trabajador_id, $horario_id, $estado = true, $dia_descanso;
    
    public $isModalOpen = false;
    public $isImportModalOpen = false;
    public $archivoExcel;

    public $areasDisponibles = [];

    protected $rules = [
        'codigo' => 'required|string|max:50',
        'nombres' => 'required|string|max:255',
        'apellidos' => 'required|string|max:255',
        'dni' => 'required|string|max:20',
        'fecha_ingreso' => 'required|date',
        'fecha_cese' => 'nullable|date|after_or_equal:fecha_ingreso',
        'sede_id' => 'required|exists:sedes,id',
        'area_id' => 'nullable|exists:areas,id',
        'tipo_trabajador_id' => 'required|exists:tipo_trabajadors,id',
        'horario_id' => 'required|exists:horarios,id',
        'dia_descanso' => 'nullable|integer|between:1,7',
        'estado' => 'boolean',
    ];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFiltroSede() { $this->resetPage(); }
    public function updatingFiltroEstado() { $this->resetPage(); }

    public function updatedSedeId($value)
    {
        $this->areasDisponibles = Area::where('sede_id', $value)->where('estado', true)->get();
        $this->area_id = null; // resetear área al cambiar sede
    }

    public function render()
    {
        $query = Trabajador::with(['sede', 'area', 'tipoTrabajador', 'horario'])
            ->where(function($q) {
                $q->where('nombres', 'like', '%' . $this->search . '%')
                  ->orWhere('apellidos', 'like', '%' . $this->search . '%')
                  ->orWhere('dni', 'like', '%' . $this->search . '%')
                  ->orWhere('codigo', 'like', '%' . $this->search . '%');
            });

        if ($this->filtroSede !== '') {
            $query->where('sede_id', $this->filtroSede);
        }

        if ($this->filtroEstado !== '') {
            $query->where('estado', $this->filtroEstado == '1');
        }

        $trabajadores = $query->orderBy('apellidos')->paginate(10);

        return view('livewire.trabajadores-manager', [
            'trabajadores' => $trabajadores,
            'sedes' => Sede::where('estado', true)->get(),
            'tipos' => TipoTrabajador::where('estado', true)->get(),
            'horarios' => Horario::all(),
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal() { $this->isModalOpen = true; }
    public function closeModal() { $this->isModalOpen = false; $this->resetInputFields(); }

    public function openImportModal() { $this->isImportModalOpen = true; }
    public function closeImportModal() { $this->isImportModalOpen = false; $this->archivoExcel = null; }

    private function resetInputFields()
    {
        $this->trabajadorId = null;
        $this->codigo = ''; $this->nombres = ''; $this->apellidos = ''; $this->dni = '';
        $this->fecha_ingreso = ''; $this->fecha_cese = null;
        $this->sede_id = ''; $this->area_id = null; $this->tipo_trabajador_id = '';
        $this->horario_id = ''; $this->dia_descanso = null; $this->estado = true;
        $this->areasDisponibles = [];
    }

    public function store()
    {
        $this->validate();

        // Unique validation custom check to exclude current
        $existsDni = Trabajador::where('dni', $this->dni)->where('id', '!=', $this->trabajadorId)->exists();
        if ($existsDni) {
            $this->addError('dni', 'El DNI ya está registrado en otro trabajador.');
            return;
        }

        Trabajador::updateOrCreate(['id' => $this->trabajadorId], [
            'codigo' => $this->codigo,
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'dni' => $this->dni,
            'fecha_ingreso' => $this->fecha_ingreso,
            'fecha_cese' => $this->fecha_cese,
            'sede_id' => $this->sede_id,
            'area_id' => $this->area_id,
            'tipo_trabajador_id' => $this->tipo_trabajador_id,
            'horario_id' => $this->horario_id,
            'dia_descanso' => $this->dia_descanso,
            'estado' => $this->estado,
        ]);

        session()->flash('message', $this->trabajadorId ? 'Trabajador actualizado.' : 'Trabajador creado.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $this->resetInputFields();
        $trabajador = Trabajador::findOrFail($id);
        
        $this->trabajadorId = $trabajador->id;
        $this->codigo = $trabajador->codigo;
        $this->nombres = $trabajador->nombres;
        $this->apellidos = $trabajador->apellidos;
        $this->dni = $trabajador->dni;
        $this->fecha_ingreso = $trabajador->fecha_ingreso;
        $this->fecha_cese = $trabajador->fecha_cese;
        $this->sede_id = $trabajador->sede_id;
        
        if ($this->sede_id) {
            $this->areasDisponibles = Area::where('sede_id', $this->sede_id)->where('estado', true)->get();
        }
        
        $this->area_id = $trabajador->area_id;
        $this->tipo_trabajador_id = $trabajador->tipo_trabajador_id;
        $this->horario_id = $trabajador->horario_id;
        $this->dia_descanso = $trabajador->dia_descanso;
        $this->estado = $trabajador->estado;

        $this->openModal();
    }

    public function cesar($id)
    {
        $trabajador = Trabajador::findOrFail($id);
        $trabajador->update([
            'estado' => false,
            'fecha_cese' => now()->toDateString()
        ]);
        session()->flash('message', 'Trabajador cesado con éxito.');
    }

    public function delete($id)
    {
        $trabajador = Trabajador::findOrFail($id);
        $trabajador->delete();
        session()->flash('message', 'Trabajador eliminado.');
    }

    public function exportExcel()
    {
        return Excel::download(new \App\Exports\TrabajadoresExport, 'trabajadores_'.date('Ymd_His').'.xlsx');
    }

    public function downloadTemplate()
    {
        return Excel::download(new \App\Exports\TrabajadoresTemplateExport, 'plantilla_trabajadores.xlsx');
    }

    public function importExcel()
    {
        $this->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new \App\Imports\TrabajadoresImport, $this->archivoExcel);
            session()->flash('message', 'Trabajadores importados con éxito.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al importar: ' . $e->getMessage());
        }

        $this->closeImportModal();
        $this->resetPage();
    }
}
