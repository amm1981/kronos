<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Sede;
use App\Models\Area;
use App\Models\Trabajador;

class SedesManager extends Component
{
    use WithPagination;

    public $nombre, $descripcion, $estado = true, $sede_id;
    public $isModalOpen = false;
    public $search = '';

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'estado' => 'boolean',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $sedes = Sede::where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.sedes-manager', [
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
        $this->resetValidation();
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->sede_id = null;
        $this->nombre = '';
        $this->descripcion = '';
        $this->estado = true;
    }

    public function store()
    {
        $this->validate();

        Sede::updateOrCreate(['id' => $this->sede_id], [
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
        ]);

        session()->flash('message', $this->sede_id ? 'Sede actualizada exitosamente.' : 'Sede creada exitosamente.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $sede = Sede::findOrFail($id);
        $this->sede_id = $sede->id;
        $this->nombre = $sede->nombre;
        $this->descripcion = $sede->descripcion;
        $this->estado = $sede->estado;

        $this->openModal();
    }

    public function delete($id)
    {
        $sede = Sede::findOrFail($id);
        
        if (Area::where('sede_id', $id)->exists() || Trabajador::where('sede_id', $id)->exists()) {
            session()->flash('error', 'No se puede eliminar la sede porque tiene áreas o trabajadores asociados.');
            return;
        }

        $sede->delete();
        session()->flash('message', 'Sede eliminada exitosamente.');
    }
}
