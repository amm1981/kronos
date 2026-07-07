<div>
    <!-- Filtros -->
    <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-wrap gap-4 items-end justify-between">
        <div class="flex flex-wrap gap-4 flex-1">
            <div class="w-full md:w-48">
                <label class="text-xs text-gray-500 mb-1 block">Fecha</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <input type="date" wire:model.live="fechaFiltro" class="pl-10 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm text-sm">
                </div>
            </div>
            
            <div class="w-full md:w-48">
                <label class="text-xs text-gray-500 mb-1 block">Sede</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <select wire:model.live="sedeFiltro" class="pl-10 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm text-sm">
                        <option value="">Todas las Sedes</option>
                        @foreach($sedes as $s)
                            <option value="{{ $s->id }}">{{ $s->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="w-full md:w-48">
                <label class="text-xs text-gray-500 mb-1 block">Área</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <select wire:model.live="areaFiltro" class="pl-10 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm text-sm">
                        <option value="">Todas las Áreas</option>
                        @foreach($areas as $a)
                            <option value="{{ $a->id }}">{{ $a->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="w-full md:w-48">
                <label class="text-xs text-gray-500 mb-1 block">Estado</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    </div>
                    <select wire:model.live="estadoFiltro" class="pl-10 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm text-sm">
                        <option value="">Todos los Estados</option>
                        <option value="Asistió">Asistió</option>
                        <option value="Tardanza">Tardanza</option>
                        <option value="Faltó">Faltó</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="text-xs text-indigo-600 dark:text-indigo-400 font-medium flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            Última actualización: {{ date('H:i') }}
        </div>
    </div>

    <!-- Tarjetas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <!-- Trabajadores Activos -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 flex items-center gap-4 relative overflow-hidden">
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex-shrink-0 flex items-center justify-center text-blue-600 dark:text-blue-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Trabajadores Activos</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $trabajadoresActivos }}</h3>
                <p class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 mt-1">100% del total</p>
            </div>
        </div>

        <!-- Marcas Registradas -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 flex items-center gap-4 relative overflow-hidden">
            <div class="w-12 h-12 rounded-xl bg-green-50 dark:bg-green-900/20 flex-shrink-0 flex items-center justify-center text-green-600 dark:text-green-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Marcas Registradas</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $marcasHoy }}</h3>
                <p class="text-[10px] font-semibold text-green-600 dark:text-green-400 mt-1">{{ $porcentajeMarcas }}% del total</p>
            </div>
        </div>

        <!-- Puntuales -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 flex items-center gap-4 relative overflow-hidden">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 flex-shrink-0 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Puntuales</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $puntuales }}</h3>
                <p class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-1">{{ $porcentajePuntuales }}% del total</p>
            </div>
        </div>

        <!-- Tardanzas -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 flex items-center gap-4 relative overflow-hidden">
            <div class="w-12 h-12 rounded-xl bg-orange-50 dark:bg-orange-900/20 flex-shrink-0 flex items-center justify-center text-orange-500 dark:text-orange-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Tardanzas</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $tardanzas }}</h3>
                <p class="text-[10px] font-semibold text-orange-500 dark:text-orange-400 mt-1">{{ $porcentajeTardanzas }}% del total</p>
            </div>
        </div>

        <!-- Ausentes -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 flex items-center gap-4 relative overflow-hidden">
            <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-900/20 flex-shrink-0 flex items-center justify-center text-red-500 dark:text-red-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Ausentes</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $ausentes }}</h3>
                <p class="text-[10px] font-semibold text-red-500 dark:text-red-400 mt-1">{{ $porcentajeAusentes }}% del total</p>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div id="charts-data" class="hidden" data-tardanzas='@json($tardanzasPorArea)' data-estado='@json([$puntuales, $tardanzas, $ausentes])'></div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6" wire:ignore>
        <!-- Gráfico Barras -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200">Tardanzas por área</h3>
                <select class="text-xs border-gray-200 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-900 text-gray-500 py-1 pl-2 pr-6 shadow-sm">
                    <option>Hoy</option>
                </select>
            </div>
            <div id="chart-tardanzas" class="w-full h-64"></div>
        </div>

        <!-- Gráfico Anillo -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200">Estado de asistencia</h3>
                <select class="text-xs border-gray-200 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-900 text-gray-500 py-1 pl-2 pr-6 shadow-sm">
                    <option>Hoy</option>
                </select>
            </div>
            <div class="flex justify-center items-center h-64 relative">
                <div id="chart-estado" class="w-full h-full flex justify-center"></div>
            </div>
        </div>
    </div>

    <!-- Tabla Alertas -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
        <div class="p-5 border-b border-gray-100 dark:border-gray-700">
            <h3 class="font-semibold text-gray-800 dark:text-gray-200">Alertas de asistencia del día</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trabajador</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gerencia / Área</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Hora programada</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Entrada</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Min. tarde</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-gray-800">
                    @forelse($alertas as $m)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 flex items-center justify-center font-bold text-xs shadow-sm">
                                    {{ substr($m->trabajador->nombres, 0, 1) }}{{ substr($m->trabajador->apellidos, 0, 1) }}
                                </div>
                                <span class="font-medium">{{ $m->trabajador->apellidos }}, {{ $m->trabajador->nombres }}</span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $m->trabajador->sede->nombre ?? '' }} / {{ $m->trabajador->area->nombre ?? '' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                {{ $m->trabajador->horario && $m->trabajador->horario->dias->where('dia_semana', \Carbon\Carbon::parse($m->fecha)->dayOfWeekIso)->first() ? substr($m->trabajador->horario->dias->where('dia_semana', \Carbon\Carbon::parse($m->fecha)->dayOfWeekIso)->first()->hora_entrada, 0, 5) : '--:--' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-center font-medium {{ $m->minutos_tardanza > 0 ? 'text-orange-500 dark:text-orange-400' : 'text-green-500 dark:text-green-400' }}">
                                {{ substr($m->hora_entrada, 0, 5) }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-center font-medium {{ $m->minutos_tardanza > 0 ? 'text-orange-500 dark:text-orange-400' : 'text-green-500 dark:text-green-400' }}">
                                {{ $m->minutos_tardanza }} min
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-center">
                                @if($m->estado_asistencia == 'Asistió' || $m->estado_asistencia == 'Puntual')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-50 text-green-600 dark:bg-green-900/20 dark:text-green-400 border border-green-200 dark:border-green-800">Puntual</span>
                                @elseif($m->estado_asistencia == 'Tardanza')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-50 text-orange-600 dark:bg-orange-900/20 dark:text-orange-400 border border-orange-200 dark:border-orange-800">Tardanza</span>
                                @elseif($m->estado_asistencia == 'Faltó')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-50 text-red-600 dark:bg-red-900/20 dark:text-red-400 border border-red-200 dark:border-red-800">Ausente</span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-50 text-gray-600 dark:bg-gray-900/20 dark:text-gray-400 border border-gray-200 dark:border-gray-700">{{ $m->estado_asistencia }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex justify-center items-center gap-2">
                                    <button class="text-gray-400 hover:text-indigo-600 bg-white dark:bg-gray-800 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 p-1.5 rounded-md transition-colors border border-gray-200 dark:border-gray-700 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                    <button class="text-gray-400 hover:text-indigo-600 bg-white dark:bg-gray-800 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 p-1.5 rounded-md transition-colors border border-gray-200 dark:border-gray-700 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 whitespace-nowrap text-sm text-center text-gray-500">Aún no hay alertas en la fecha seleccionada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 flex justify-between items-center">
            <span class="text-xs text-gray-500 font-medium">Mostrando 1 a {{ $alertas->count() }} de {{ $alertas->count() }} registros</span>
            <div class="flex items-center gap-1">
                <button class="p-1 border border-gray-200 dark:border-gray-700 rounded bg-white dark:bg-gray-800 text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
                <button class="px-2.5 py-1 border border-indigo-500 bg-indigo-500 text-white text-xs rounded font-medium shadow-sm">1</button>
                <button class="p-1 border border-gray-200 dark:border-gray-700 rounded bg-white dark:bg-gray-800 text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
            </div>
        </div>
    </div>

    <!-- Scripts para Gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const initCharts = () => {
                const isDark = document.documentElement.classList.contains('dark');
                const textColor = isDark ? '#9ca3af' : '#6b7280';
                const gridColor = isDark ? '#374151' : '#f3f4f6';

                const dataEl = document.getElementById('charts-data');
                if (!dataEl) return;
                
                let tardanzasData = JSON.parse(dataEl.dataset.tardanzas);
                let estadoData = JSON.parse(dataEl.dataset.estado);

                // Chart Tardanzas (Barras)
                let categories = Object.keys(tardanzasData);
                let data = Object.values(tardanzasData);
                
                // Si está vacío para mostrar algo visual
                if (categories.length === 0) {
                    categories = ['Sin datos'];
                    data = [0];
                }

                const barOptions = {
                    series: [{
                        name: 'Tardanzas',
                        data: data
                    }],
                    chart: {
                        type: 'bar',
                        height: 250,
                        toolbar: { show: false },
                        fontFamily: 'Inter, sans-serif',
                        background: 'transparent',
                        animations: { enabled: false }
                    },
                    colors: ['#f97316'], // orange-500
                    plotOptions: {
                        bar: {
                            columnWidth: '25%',
                            borderRadius: 4,
                            dataLabels: { position: 'top' }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        offsetY: -20,
                        style: { fontSize: '12px', colors: [textColor] }
                    },
                    xaxis: {
                        categories: categories,
                        axisBorder: { show: false },
                        axisTicks: { show: false },
                        labels: { style: { colors: textColor, fontWeight: 500 } }
                    },
                    yaxis: {
                        labels: { style: { colors: textColor, fontWeight: 500 } }
                    },
                    grid: {
                        borderColor: gridColor,
                        strokeDashArray: 4,
                        yaxis: { lines: { show: true } }
                    },
                    theme: { mode: isDark ? 'dark' : 'light' }
                };

                // Chart Estado (Donut)
                const donutOptions = {
                    series: estadoData,
                    chart: {
                        type: 'donut',
                        height: 250,
                        fontFamily: 'Inter, sans-serif',
                        background: 'transparent',
                        animations: { enabled: false }
                    },
                    labels: ['Puntuales', 'Tardanzas', 'Ausentes'],
                    colors: ['#10b981', '#f59e0b', '#ef4444'],
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '75%',
                                labels: {
                                    show: true,
                                    name: { show: false },
                                    value: {
                                        show: true,
                                        fontSize: '24px',
                                        fontWeight: 700,
                                        color: isDark ? '#fff' : '#111827',
                                        formatter: function (val) {
                                            return val;
                                        }
                                    },
                                    total: {
                                        show: true,
                                        showAlways: true,
                                        label: 'Total',
                                        fontSize: '14px',
                                        color: textColor,
                                        formatter: function (w) {
                                            return w.globals.seriesTotals.reduce((a, b) => {
                                                return a + b
                                            }, 0)
                                        }
                                    }
                                }
                            }
                        }
                    },
                    dataLabels: { enabled: false },
                    stroke: { width: 0 },
                    legend: {
                        position: 'right',
                        offsetY: 0,
                        height: 230,
                        markers: { radius: 12 },
                        itemMargin: { horizontal: 10, vertical: 5 },
                        formatter: function(seriesName, opts) {
                            let total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                            total = total === 0 ? 1 : total;
                            let val = opts.w.globals.seriesTotals[opts.seriesIndex];
                            let percent = Math.round((val / total) * 100);
                            return [seriesName, " <span style='float: right; margin-left: 20px; font-weight: 600; color:"+textColor+"'>" + val + " (" + percent + "%)</span>"]
                        }
                    },
                    theme: { mode: isDark ? 'dark' : 'light' }
                };

                if (window.tardanzasChart) window.tardanzasChart.destroy();
                if (window.estadoChart) window.estadoChart.destroy();

                window.tardanzasChart = new ApexCharts(document.querySelector("#chart-tardanzas"), barOptions);
                window.estadoChart = new ApexCharts(document.querySelector("#chart-estado"), donutOptions);

                window.tardanzasChart.render();
                window.estadoChart.render();
            };

            initCharts();

            Livewire.hook('morph.updated', () => {
                initCharts();
            });
        });
    </script>
</div>
