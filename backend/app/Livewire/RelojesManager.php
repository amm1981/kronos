<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Reloj;
use App\Models\Sede;

class RelojesManager extends Component
{
    use WithPagination;

    public $nombre, $ip, $puerto = 4370, $estado = true, $sede_id, $reloj_id;
    public $isModalOpen = false;
    public $search = '';

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'ip' => 'nullable|string|max:45',
        'puerto' => 'required|integer',
        'estado' => 'boolean',
        'sede_id' => 'nullable|exists:sedes,id',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $relojes = Reloj::with('sede')
            ->where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.relojes-manager', [
            'relojes' => $relojes,
            'sedes' => Sede::where('estado', true)->get()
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
        $this->reloj_id = null;
        $this->nombre = '';
        $this->ip = '';
        $this->puerto = 4370;
        $this->estado = true;
        $this->sede_id = null;
    }

    public function store()
    {
        $this->validate();

        Reloj::updateOrCreate(['id' => $this->reloj_id], [
            'nombre' => $this->nombre,
            'ip' => $this->ip,
            'puerto' => $this->puerto,
            'estado' => $this->estado,
            'sede_id' => $this->sede_id,
        ]);

        session()->flash('message', $this->reloj_id ? 'Reloj actualizado exitosamente.' : 'Reloj registrado exitosamente.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $reloj = Reloj::findOrFail($id);
        $this->reloj_id = $reloj->id;
        $this->nombre = $reloj->nombre;
        $this->ip = $reloj->ip;
        $this->puerto = $reloj->puerto;
        $this->estado = $reloj->estado;
        $this->sede_id = $reloj->sede_id;

        $this->openModal();
    }

    public function delete($id)
    {
        $reloj = Reloj::findOrFail($id);
        $reloj->delete();
        session()->flash('message', 'Reloj eliminado exitosamente.');
    }

    public function testConnection($id)
    {
        $reloj = Reloj::findOrFail($id);

        if (!$reloj->ip || !$reloj->puerto) {
            $this->dispatch('connection-tested', ['id' => $id, 'status' => 'offline', 'message' => 'IP o Puerto inválido']);
            return;
        }

        $host = $reloj->ip;
        $port = $reloj->puerto;
        $timeout = 2;

        try {
            $connection = @fsockopen($host, $port, $errno, $errstr, $timeout);

            if (is_resource($connection)) {
                fclose($connection);
                $this->dispatch('connection-tested', ['id' => $id, 'status' => 'online', 'message' => 'En Red']);
            } else {
                $this->dispatch('connection-tested', ['id' => $id, 'status' => 'offline', 'message' => 'Desconectado']);
            }
        } catch (\Exception $e) {
            $this->dispatch('connection-tested', ['id' => $id, 'status' => 'offline', 'message' => 'Desconectado']);
        }
    }
}
