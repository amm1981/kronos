<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Reporte Consolidado de Asistencia') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-4">
                    <div class="w-full md:w-auto flex gap-4">
                        <div>
                            <label class="text-xs text-gray-500 block">Buscar</label>
                            <input type="text" wire:model="search" placeholder="DNI, nombres..." class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm w-48" @keydown.enter="$wire.aplicarFiltros()">
                        </div>
                        <div x-data="{ range: @entangle('fechaRango') }" x-init="
                            flatpickr($refs.picker, {
                                mode: 'range',
                                dateFormat: 'Y-m-d',
                                locale: 'es',
                                defaultDate: range.split(' to '),
                                onChange: function(selectedDates, dateStr) {
                                    range = dateStr;
                                }
                            });
                        ">
                            <label class="text-xs text-gray-500 block mb-1">Rango de Fechas</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <input x-ref="picker" type="text" class="pl-10 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm w-56 text-sm" placeholder="Seleccionar rango...">
                            </div>
                        </div>
                        <div class="w-full md:w-auto">
                            <label class="text-xs text-gray-500 block">Sede</label>
                            <select wire:model="sedeFiltro" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm">
                                <option value="">Todas las Sedes</option>
                                @foreach($sedes as $s)
                                    <option value="{{ $s->id }}">{{ $s->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="w-full md:w-auto flex gap-2 justify-end items-end">
                        <button wire:click="aplicarFiltros" class="inline-flex justify-center items-center w-[42px] h-[42px] bg-transparent border border-[#4338CA] text-[#4338CA] hover:bg-indigo-50 dark:border-white dark:text-white dark:hover:bg-gray-700 rounded-md transition ease-in-out duration-150" title="Buscar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                        @can('exportar reportes')
                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                <button @click="open = !open" @click.away="open = false" class="inline-flex items-center justify-center px-4 h-[42px] bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150 gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Exportar
                                    <svg class="w-4 h-4 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>

                                <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 z-50 divide-y divide-gray-100 dark:divide-gray-700" style="display: none;">
                                    <div class="py-1">
                                        <button wire:click="exportarIndividual" @click="open = false" class="group flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-indigo-50 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-white transition-colors">
                                            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            Reporte Individual
                                        </button>
                                        <button wire:click="exportExcel" @click="open = false" class="group flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-indigo-50 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-white transition-colors">
                                            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            Reporte Consolidado
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endcan
                    </div>
                </div>

                @if (session()->has('message'))
                    <div class="mb-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative">
                        <span class="block sm:inline">{{ session('message') }}</span>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left w-12">
                                    <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 cursor-pointer w-4 h-4">
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Trabajador</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ubicación</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Días Asistidos</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Cant. Tardanzas</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Min. Tardanzas</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Min. Extras</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($trabajadores as $t)
                                @php
                                    $diasAsistidos = $t->marcas->whereIn('estado_asistencia', ['Asistió', 'Tardanza'])->count();
                                    $cantTardanzas = $t->marcas->where('estado_asistencia', 'Tardanza')->count();
                                    $minTardanzas = $t->marcas->sum('minutos_tardanza');
                                    $minExtras = $t->marcas->sum('minutos_extras');
                                @endphp
                                <tbody x-data="{ expanded: false }">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors cursor-pointer" @click="expanded = !expanded">
                                        <td class="px-4 py-4 whitespace-nowrap" @click.stop>
                                            <input type="checkbox" wire:model.live="selectedTrabajadores" value="{{ $t->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 cursor-pointer w-4 h-4">
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-gray-400 transform transition-transform" :class="{'rotate-90': expanded}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $t->apellidos }}, {{ $t->nombres }}</div>
                                                    <div class="text-xs text-gray-500">{{ $t->dni }} | {{ $t->codigo }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">{{ $t->sede->nombre ?? 'N/A' }}</div>
                                            <div class="text-xs text-gray-500">{{ $t->area->nombre ?? '' }}</div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ $diasAsistidos }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-center">
                                            @if($cantTardanzas > 0)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                    {{ $cantTardanzas }}
                                                </span>
                                            @else
                                                <span class="text-gray-500">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-bold text-orange-600">
                                            {{ $minTardanzas > 0 ? $minTardanzas : '-' }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-bold text-blue-600">
                                            {{ $minExtras > 0 ? $minExtras : '-' }}
                                        </td>
                                    </tr>
                                    <tr x-show="expanded" x-transition class="bg-gray-50 dark:bg-gray-900">
                                        <td colspan="7" class="px-6 py-4">
                                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden shadow-sm">
                                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                                    <thead class="bg-gray-100 dark:bg-gray-800">
                                                        <tr>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fecha</th>
                                                            <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ingreso Real</th>
                                                            <th class="px-3 py-2 text-center text-xs font-medium text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Ingreso Calc.</th>
                                                            <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Salida Real</th>
                                                            <th class="px-3 py-2 text-center text-xs font-medium text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Salida Calc.</th>
                                                            <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                                        @forelse($t->marcas as $m)
                                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                                                <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-900 dark:text-gray-300">{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y') }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-xs text-center text-gray-900 dark:text-gray-300">{{ substr($m->hora_entrada, 0, 5) }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-xs text-center font-bold text-indigo-600 dark:text-indigo-400">{{ $m->hora_entrada_calculada ? substr($m->hora_entrada_calculada, 0, 5) : substr($m->hora_entrada, 0, 5) }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-xs text-center text-gray-900 dark:text-gray-300">{{ $m->hora_salida ? substr($m->hora_salida, 0, 5) : '--:--' }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-xs text-center font-bold text-indigo-600 dark:text-indigo-400">{{ $m->hora_salida_calculada ? substr($m->hora_salida_calculada, 0, 5) : ($m->hora_salida ? substr($m->hora_salida, 0, 5) : '--:--') }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-xs text-center">
                                                                    @if($m->estado_asistencia == 'Asistió')
                                                                        <span class="text-green-600 dark:text-green-400 font-semibold">Asistió</span>
                                                                    @elseif($m->estado_asistencia == 'Tardanza')
                                                                        <span class="text-orange-600 dark:text-orange-400 font-semibold">Tardanza ({{ $m->minutos_tardanza }}m)</span>
                                                                    @elseif($m->estado_asistencia == 'Faltó')
                                                                        <span class="text-red-600 dark:text-red-400 font-semibold">Faltó</span>
                                                                    @else
                                                                        <span class="text-gray-600 dark:text-gray-400 font-semibold">{{ $m->estado_asistencia }}</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="6" class="px-3 py-2 text-center text-xs text-gray-500">Sin marcas registradas.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-4 whitespace-nowrap text-sm text-center text-gray-500">No se encontraron datos para este mes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $trabajadores->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
