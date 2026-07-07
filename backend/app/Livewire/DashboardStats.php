<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Trabajador;
use App\Models\Marca;
use App\Models\Sede;
use Carbon\Carbon;

class DashboardStats extends Component
{
    public $fechaFiltro;
    public $sedeFiltro = '';
    public $areaFiltro = '';
    public $estadoFiltro = '';

    public function mount()
    {
        $this->fechaFiltro = Carbon::today()->toDateString();
    }

    public function render()
    {
        // Base query for Trabajadores Activos
        $queryTrabajadores = Trabajador::where('estado', true);
        if ($this->sedeFiltro) {
            $queryTrabajadores->where('sede_id', $this->sedeFiltro);
        }
        if ($this->areaFiltro) {
            $queryTrabajadores->where('area_id', $this->areaFiltro);
        }
        $trabajadoresActivos = $queryTrabajadores->count();

        // Base query for Marcas de Hoy
        $queryMarcas = Marca::with(['trabajador.sede', 'trabajador.area', 'trabajador.horario.dias'])
                            ->where('fecha', $this->fechaFiltro);
                            
        if ($this->sedeFiltro) {
            $queryMarcas->whereHas('trabajador', function($q) {
                $q->where('sede_id', $this->sedeFiltro);
            });
        }
        if ($this->areaFiltro) {
            $queryMarcas->whereHas('trabajador', function($q) {
                $q->where('area_id', $this->areaFiltro);
            });
        }
        if ($this->estadoFiltro) {
            $queryMarcas->where('estado_asistencia', $this->estadoFiltro);
        }

        $todasLasMarcas = clone $queryMarcas;
        $todasLasMarcas = $todasLasMarcas->get();
        $marcasHoy = $todasLasMarcas->count();

        // Calculando métricas específicas desde la colección para no hacer tantas queries
        $puntuales = $todasLasMarcas->whereIn('estado_asistencia', ['Asistió', 'Puntual', 'Día Libre Trabajado', 'Trabajó en Día de Descanso'])->count();
        $tardanzas = $todasLasMarcas->where('estado_asistencia', 'Tardanza')->count();
        $faltas = $todasLasMarcas->where('estado_asistencia', 'Faltó')->count();

        // Ausentes (asumiendo que los que no marcaron son ausentes, más los que marcaron como falta)
        // Si hay filtros de estado, esto afecta, pero dejaremos el total general menos los que asistieron.
        $ausentes = max(0, $trabajadoresActivos - ($puntuales + $tardanzas));

        // Porcentajes
        $totalParaPorcentaje = $trabajadoresActivos > 0 ? $trabajadoresActivos : 1; // evitar division por 0
        $porcentajePuntuales = round(($puntuales / $totalParaPorcentaje) * 100, 1);
        $porcentajeTardanzas = round(($tardanzas / $totalParaPorcentaje) * 100, 1);
        $porcentajeAusentes = round(($ausentes / $totalParaPorcentaje) * 100, 1);
        $porcentajeMarcas = round(($marcasHoy / $totalParaPorcentaje) * 100, 1);

        // Agrupación de Tardanzas por Área (Para Gráfico de Barras)
        $tardanzasPorArea = $todasLasMarcas->where('estado_asistencia', 'Tardanza')->groupBy(function($marca) {
            return $marca->trabajador->area ? $marca->trabajador->area->nombre : 'Sin Área';
        })->map(function($item) {
            return $item->count();
        });

        // Últimas marcas o Alertas del día (tabla inferior)
        $alertas = clone $queryMarcas;
        $alertas = $alertas->orderBy('hora_entrada', 'desc')->take(5)->get();

        $sedes = Sede::where('estado', true)->get();
        $areas = \App\Models\Area::where('estado', true)->get();

        return view('livewire.dashboard-stats', [
            'trabajadoresActivos' => $trabajadoresActivos,
            'marcasHoy' => $marcasHoy,
            'puntuales' => $puntuales,
            'tardanzas' => $tardanzas,
            'ausentes' => $ausentes,
            'porcentajePuntuales' => $porcentajePuntuales,
            'porcentajeTardanzas' => $porcentajeTardanzas,
            'porcentajeAusentes' => $porcentajeAusentes,
            'porcentajeMarcas' => $porcentajeMarcas > 100 ? 100 : $porcentajeMarcas,
            'alertas' => $alertas,
            'sedes' => $sedes,
            'areas' => $areas,
            'tardanzasPorArea' => $tardanzasPorArea
        ]);
    }
}
