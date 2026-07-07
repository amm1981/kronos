<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Area;
use App\Models\Sede;

class AreasManager extends Component
{
    use WithPagination;

    public $search = '';
    public $areaId, $sede_id, $nombre, $estado = true;
    public $isModalOpen = false;

    protected $rules = [
        'sede_id' => 'required|exists:sedes,id',
        'nombre' => 'required|string|max:255',
        'estado' => 'boolean',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $areas = Area::with('sede')
            ->where('nombre', 'like', '%' . $this->search . '%')
            ->orWhereHas('sede', function($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        $sedes = Sede::where('estado', true)->get();

        return view('livewire.areas-manager', [
            'areas' => $areas,
            'sedes' => $sedes,
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->areaId = null;
        $this->sede_id = '';
        $this->nombre = '';
        $this->estado = true;
    }

    public function store()
    {
        $this->validate();

        Area::updateOrCreate(['id' => $this->areaId], [
            'sede_id' => $this->sede_id,
            'nombre' => $this->nombre,
            'estado' => $this->estado,
        ]);

        session()->flash('message', $this->areaId ? 'Área actualizada con éxito.' : 'Área creada con éxito.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $area = Area::findOrFail($id);
        $this->areaId = $area->id;
        $this->sede_id = $area->sede_id;
        $this->nombre = $area->nombre;
        $this->estado = $area->estado;

        $this->openModal();
    }

    public function delete($id)
    {
        $area = Area::findOrFail($id);
        
        // Asumiendo que área tiene trabajadores
        // if ($area->trabajadores()->count() > 0) {
        //     session()->flash('error', 'No se puede eliminar el área porque tiene trabajadores asociados.');
        //     return;
        // }

        $area->delete();
        session()->flash('message', 'Área eliminada con éxito.');
    }
}
