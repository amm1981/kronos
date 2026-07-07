<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Models\Horario;
use App\Models\HorarioDia;
use App\Models\TipoTrabajador;
use Illuminate\Support\Facades\DB;

class HorariosManager extends Component
{
    use WithPagination;

    #[Computed]
    public function totalHoras()
    {
        $totalMinutos = 0;
        foreach ($this->dias as $dia) {
            if (!empty($dia['hora_entrada']) && !empty($dia['hora_salida'])) {
                try {
                    $entrada = \Carbon\Carbon::createFromFormat('H:i', substr($dia['hora_entrada'], 0, 5));
                    $salida = \Carbon\Carbon::createFromFormat('H:i', substr($dia['hora_salida'], 0, 5));
                    // Manejar cruce de medianoche si la salida es menor a la entrada
                    if ($salida->lessThan($entrada)) {
                        $salida->addDay();
                    }
                    $minutos = $entrada->diffInMinutes($salida);
                    
                    if (!empty($dia['tiene_refrigerio']) && !empty($dia['inicio_refrigerio']) && !empty($dia['fin_refrigerio'])) {
                        $inicioRef = \Carbon\Carbon::createFromFormat('H:i', substr($dia['inicio_refrigerio'], 0, 5));
                        $finRef = \Carbon\Carbon::createFromFormat('H:i', substr($dia['fin_refrigerio'], 0, 5));
                        if ($finRef->lessThan($inicioRef)) {
                            $finRef->addDay();
                        }
                        $minutos -= $inicioRef->diffInMinutes($finRef);
                    }
                    $totalMinutos += max(0, $minutos);
                } catch (\Exception $e) {
                    // Ignorar errores de formato temporalmente mientras el usuario escribe
                }
            }
        }
        return round($totalMinutos / 60, 2);
    }

    public $search = '';
    public $horarioId, $nombre;
    public $tiposSeleccionados = [];
    public $dias = [];
    public $isModalOpen = false;

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'tiposSeleccionados' => 'array',
        'dias.*.dia_semana' => 'required|integer|min:1|max:7',
        'dias.*.hora_entrada' => 'nullable|date_format:H:i',
        'dias.*.hora_salida' => 'nullable|date_format:H:i',
        'dias.*.tiene_refrigerio' => 'boolean',
        'dias.*.inicio_refrigerio' => 'nullable|date_format:H:i',
        'dias.*.fin_refrigerio' => 'nullable|date_format:H:i',
    ];

    public function mount()
    {
        $this->initDias();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    private function initDias()
    {
        $this->dias = [];
        for ($i = 1; $i <= 7; $i++) {
            $this->dias[$i] = [
                'dia_semana' => $i,
                'hora_entrada' => null,
                'hora_salida' => null,
                'tiene_refrigerio' => false,
                'inicio_refrigerio' => null,
                'fin_refrigerio' => null,
            ];
        }
    }

    public function render()
    {
        $horarios = Horario::with(['dias', 'tiposTrabajador'])
            ->where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        $tipos = TipoTrabajador::where('estado', true)->get();

        return view('livewire.horarios-manager', [
            'horarios' => $horarios,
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
        $this->horarioId = null;
        $this->nombre = '';
        $this->tiposSeleccionados = [];
        $this->initDias();
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {
            $horario = Horario::updateOrCreate(['id' => $this->horarioId], [
                'nombre' => $this->nombre,
            ]);

            // Sincronizar tipos de trabajador
            $horario->tiposTrabajador()->sync($this->tiposSeleccionados);

            // Guardar los días
            foreach ($this->dias as $dia) {
                if ($dia['hora_entrada'] && $dia['hora_salida']) {
                    // Calcular horas efectivas
                    $entrada = \Carbon\Carbon::createFromFormat('H:i', $dia['hora_entrada']);
                    $salida = \Carbon\Carbon::createFromFormat('H:i', $dia['hora_salida']);
                    $minutosTotales = $entrada->diffInMinutes($salida);
                    
                    if ($dia['tiene_refrigerio'] && $dia['inicio_refrigerio'] && $dia['fin_refrigerio']) {
                        $inicioRef = \Carbon\Carbon::createFromFormat('H:i', $dia['inicio_refrigerio']);
                        $finRef = \Carbon\Carbon::createFromFormat('H:i', $dia['fin_refrigerio']);
                        $minutosRefrigerio = $inicioRef->diffInMinutes($finRef);
                        $minutosTotales -= $minutosRefrigerio;
                    }

                    $horasEfectivas = $minutosTotales / 60;

                    HorarioDia::updateOrCreate(
                        ['horario_id' => $horario->id, 'dia_semana' => $dia['dia_semana']],
                        [
                            'hora_entrada' => $dia['hora_entrada'],
                            'hora_salida' => $dia['hora_salida'],
                            'tiene_refrigerio' => $dia['tiene_refrigerio'],
                            'inicio_refrigerio' => $dia['tiene_refrigerio'] ? $dia['inicio_refrigerio'] : null,
                            'fin_refrigerio' => $dia['tiene_refrigerio'] ? $dia['fin_refrigerio'] : null,
                            'horas_efectivas' => $horasEfectivas,
                        ]
                    );
                } else {
                    // Si no tiene horas, borrar si existía
                    HorarioDia::where('horario_id', $horario->id)->where('dia_semana', $dia['dia_semana'])->delete();
                }
            }
        });

        session()->flash('message', $this->horarioId ? 'Horario actualizado con éxito.' : 'Horario creado con éxito.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $this->resetInputFields();
        $horario = Horario::with(['dias', 'tiposTrabajador'])->findOrFail($id);
        
        $this->horarioId = $horario->id;
        $this->nombre = $horario->nombre;
        $this->tiposSeleccionados = $horario->tiposTrabajador->pluck('id')->toArray();

        foreach ($horario->dias as $dia) {
            $this->dias[$dia->dia_semana] = [
                'dia_semana' => $dia->dia_semana,
                'hora_entrada' => substr($dia->hora_entrada, 0, 5),
                'hora_salida' => substr($dia->hora_salida, 0, 5),
                'tiene_refrigerio' => $dia->tiene_refrigerio,
                'inicio_refrigerio' => $dia->inicio_refrigerio ? substr($dia->inicio_refrigerio, 0, 5) : null,
                'fin_refrigerio' => $dia->fin_refrigerio ? substr($dia->fin_refrigerio, 0, 5) : null,
            ];
        }

        $this->openModal();
    }

    public function delete($id)
    {
        $horario = Horario::findOrFail($id);
        
        // Faltaría validar si hay trabajadores usando este horario antes de borrar
        
        $horario->delete();
        session()->flash('message', 'Horario eliminado con éxito.');
    }
}
