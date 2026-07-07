<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Trabajador;
use App\Models\Sede;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class ReportesManager extends Component
{
    use WithPagination;

    public $fechaRango;
    public $sedeFiltro = '';
    public $search = '';
    
    public $selectedTrabajadores = [];
    public $selectAll = false;

    public function mount()
    {
        $inicio = Carbon::now()->startOfMonth()->format('Y-m-d');
        $fin = Carbon::now()->format('Y-m-d');
        $this->fechaRango = $inicio . ' to ' . $fin;
    }

    public function aplicarFiltros()
    {
        $this->resetPage();
        $this->resetSelection();
    }

    private function resetSelection()
    {
        $this->selectedTrabajadores = [];
        $this->selectAll = false;
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedTrabajadores = $this->getFilteredQuery()->pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->selectedTrabajadores = [];
        }
    }

    private function getFilteredQuery()
    {
        $query = Trabajador::where('estado', true);

        if ($this->sedeFiltro) {
            $query->where('sede_id', $this->sedeFiltro);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->where('nombres', 'like', '%' . $this->search . '%')
                  ->orWhere('apellidos', 'like', '%' . $this->search . '%')
                  ->orWhere('dni', 'like', '%' . $this->search . '%')
                  ->orWhere('codigo', 'like', '%' . $this->search . '%');
            });
        }

        return $query;
    }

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
        [$inicioMes, $finMes] = $this->getRangoFechas();

        $query = clone $this->getFilteredQuery();
        
        $query->with(['marcas' => function($q) use ($inicioMes, $finMes) {
            $q->whereBetween('fecha', [$inicioMes, $finMes])->orderBy('fecha', 'asc');
        }, 'sede', 'area']);

        // Obtener la colección paginada
        $trabajadores = $query->orderBy('apellidos')->paginate(15);
        
        $sedes = Sede::where('estado', true)->get();

        return view('livewire.reportes-manager', [
            'trabajadores' => $trabajadores,
            'sedes' => $sedes,
            'inicioMes' => $inicioMes,
            'finMes' => $finMes,
        ]);
    }

    public function exportarIndividual()
    {
        if (count($this->selectedTrabajadores) === 0) {
            session()->flash('message', 'Debe seleccionar al menos un trabajador para la exportación individual.');
            return;
        }

        [$inicioMes, $finMes] = $this->getRangoFechas();

        return Excel::download(new \App\Exports\ReporteIndividualExport($this->selectedTrabajadores, $inicioMes, $finMes), 'asistencia_individual_'.date('Ymd_His').'.xlsx');
    }

    public function exportExcel()
    {
        [$inicioMes, $finMes] = $this->getRangoFechas();
        
        $trabajadoresIds = count($this->selectedTrabajadores) > 0 
            ? $this->selectedTrabajadores 
            : $this->getFilteredQuery()->pluck('id')->toArray();

        if (count($trabajadoresIds) === 0) {
            session()->flash('message', 'No hay trabajadores para exportar.');
            return;
        }

        return Excel::download(new \App\Exports\ReportesExport($trabajadoresIds, $inicioMes, $finMes), 'consolidado_asistencia_'.date('Ymd_His').'.xlsx');
    }
}
