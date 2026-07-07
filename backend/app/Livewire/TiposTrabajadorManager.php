<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\TipoTrabajador;

class TiposTrabajadorManager extends Component
{
    use WithPagination;

    public $search = '';
    public $tipoId, $nombre, $estado = true;
    public $isModalOpen = false;

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'estado' => 'boolean',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $tipos = TipoTrabajador::where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.tipos-trabajador-manager', [
            'tipos' => $tipos,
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
        $this->tipoId = null;
        $this->nombre = '';
        $this->estado = true;
    }

    public function store()
    {
        $this->validate();

        TipoTrabajador::updateOrCreate(['id' => $this->tipoId], [
            'nombre' => $this->nombre,
            'estado' => $this->estado,
        ]);

        session()->flash('message', $this->tipoId ? 'Tipo de Trabajador actualizado con éxito.' : 'Tipo de Trabajador creado con éxito.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $tipo = TipoTrabajador::findOrFail($id);
        $this->tipoId = $tipo->id;
        $this->nombre = $tipo->nombre;
        $this->estado = $tipo->estado;

        $this->openModal();
    }

    public function delete($id)
    {
        $tipo = TipoTrabajador::findOrFail($id);
        
        $tipo->delete();
        session()->flash('message', 'Tipo de Trabajador eliminado con éxito.');
    }
}
