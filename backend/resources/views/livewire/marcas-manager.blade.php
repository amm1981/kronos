<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestión de Marcas') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-4">
                    <div class="w-full md:w-1/4 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 block">Buscar</label>
                        <input wire:model.live="search" type="text" placeholder="Buscar trabajador..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    </div>
                    <div class="w-full md:w-auto flex gap-4 items-end">
                        <div x-data="{ range: @entangle('fechaRango').live }" x-init="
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
                            <label class="text-xs text-gray-500 block">Rango de Fechas</label>
                            <input x-ref="picker" type="text" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm w-56 text-center" placeholder="Rango de fechas...">
                        </div>
                        
                        <div class="w-full md:w-auto">
                            <label class="text-xs text-gray-500 block">Estado</label>
                            <select wire:model.live="filtroEstado" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm">
                                <option value="">Todos los Estados</option>
                                <option value="Asistió">Asistió</option>
                                <option value="Tardanza">Tardanza</option>
                                <option value="Día Libre Trabajado">Día Libre Trabajado</option>
                            </select>
                        </div>
                    </div>
                    <div class="w-full md:w-auto flex gap-2 justify-end items-end">
                        @can('exportar marcas')
                            <button wire:click="exportExcel" class="inline-flex items-center px-4 h-[42px] bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                                Exportar
                            </button>
                        @endcan
                        @can('crear marcas')
                            <button wire:click="create" class="inline-flex items-center px-4 h-[42px] bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150">
                                Registrar Marca
                            </button>
                        @endcan
                    </div>
                </div>

                @if (session()->has('message'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        <span class="block sm:inline">{{ session('message') }}</span>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fecha</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Trabajador</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ingreso</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Salida</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tardanza</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($marcas as $m)
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $m->trabajador->apellidos }}, {{ $m->trabajador->nombres }}</div>
                                        <div class="text-xs text-gray-500">{{ $m->trabajador->gerencia->nombre ?? '' }} / {{ $m->trabajador->area->nombre ?? '' }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-center font-bold text-green-600">
                                        {{ substr($m->hora_entrada, 0, 5) }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-center font-bold text-red-600">
                                        {{ $m->hora_salida ? substr($m->hora_salida, 0, 5) : '--:--' }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-center text-orange-500 font-semibold">
                                        {{ $m->minutos_tardanza > 0 ? $m->minutos_tardanza . ' min' : '-' }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if($m->estado_asistencia == 'Asistió')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Asistió</span>
                                        @elseif($m->estado_asistencia == 'Tardanza')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">Tardanza</span>
                                        @elseif($m->estado_asistencia == 'Faltó')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Faltó</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $m->estado_asistencia }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @can('editar marcas')
                                            <button wire:click="edit({{ $m->id }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 mr-2">Editar</button>
                                        @endcan
                                        @can('eliminar marcas')
                                            <button wire:click="delete({{ $m->id }})" onclick="confirm('¿Seguro que desea eliminar esta marca?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900 dark:text-red-400">Borrar</button>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-4 whitespace-nowrap text-sm text-center text-gray-500">No se encontraron marcas en este periodo.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $marcas->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal CRUD -->
    @if($isModalOpen)
    <div class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeModal"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form wire:submit.prevent="store">
                    <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white mb-4">
                            {{ $marcaId ? 'Editar Marca' : 'Registrar Marca' }}
                        </h3>
                        
                        <div class="grid grid-cols-1 gap-4">
                            <div x-data="{
                                search: '',
                                open: false,
                                selectedId: @entangle('trabajador_id'),
                                get selectedName() {
                                    let active = this.options.find(o => o.id == this.selectedId);
                                    return active ? active.name : 'Seleccione un trabajador...';
                                },
                                options: [
                                    @foreach($trabajadores as $t)
                                        { id: {{ $t->id }}, name: '{{ addslashes($t->apellidos . ', ' . $t->nombres . ' (' . $t->dni . ')') }}' },
                                    @endforeach
                                ],
                                get filteredOptions() {
                                    if (this.search === '') return this.options;
                                    return this.options.filter(i => i.name.toLowerCase().includes(this.search.toLowerCase()));
                                },
                                selectOption(opt) {
                                    this.selectedId = opt.id;
                                    this.search = '';
                                    this.open = false;
                                }
                            }" class="relative">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Trabajador</label>
                                <div @click="open = !open" class="block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm px-3 py-2 cursor-pointer flex justify-between items-center transition-colors hover:border-indigo-400">
                                    <span x-text="selectedName" :class="{'text-gray-400': !selectedId}"></span>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                                <div x-show="open" @click.away="open = false" class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow-lg" x-cloak style="display: none;">
                                    <div class="p-2 border-b border-gray-100 dark:border-gray-700">
                                        <input x-model="search" type="text" placeholder="Buscar por nombre o DNI..." class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                                    </div>
                                    <ul class="max-h-48 overflow-y-auto py-1">
                                        <template x-for="opt in filteredOptions" :key="opt.id">
                                            <li @click="selectOption(opt)" class="px-3 py-2 hover:bg-indigo-50 dark:hover:bg-indigo-900/50 cursor-pointer text-sm text-gray-700 dark:text-gray-300 transition-colors" x-text="opt.name"></li>
                                        </template>
                                        <li x-show="filteredOptions.length === 0" class="px-3 py-4 text-sm text-gray-500 text-center">No se encontraron resultados</li>
                                    </ul>
                                </div>
                                @error('trabajador_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha</label>
                                <input type="date" wire:model="fecha" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                @error('fecha') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hora Ingreso</label>
                                    <input type="text" x-data x-init="mdtimepicker($el, { theme: 'indigo' }); $el.addEventListener('timechanged', (e) => { let val = e.detail.time || e.detail.value; if (typeof val === 'string' && val.match(/AM|PM/i)) { let [time, mod] = val.split(' '); let [h, m] = time.split(':'); if (h === '12') h = '00'; if (mod.toUpperCase() === 'PM') h = parseInt(h, 10) + 12; val = h.toString().padStart(2, '0') + ':' + m; } $wire.set('hora_entrada', val); })" wire:model="hora_entrada" readonly placeholder="--:--" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm cursor-pointer text-center">
                                    @error('hora_entrada') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hora Salida</label>
                                    <input type="text" x-data x-init="mdtimepicker($el, { theme: 'indigo' }); $el.addEventListener('timechanged', (e) => { let val = e.detail.time || e.detail.value; if (typeof val === 'string' && val.match(/AM|PM/i)) { let [time, mod] = val.split(' '); let [h, m] = time.split(':'); if (h === '12') h = '00'; if (mod.toUpperCase() === 'PM') h = parseInt(h, 10) + 12; val = h.toString().padStart(2, '0') + ':' + m; } $wire.set('hora_salida', val); })" wire:model="hora_salida" readonly placeholder="--:--" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm cursor-pointer text-center">
                                    @error('hora_salida') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Observaciones</label>
                                <textarea wire:model="observacion" rows="2" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"></textarea>
                                @error('observacion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-4 border-t border-gray-100 dark:border-gray-700 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                        <button type="button" wire:click="closeModal" class="inline-flex justify-center items-center rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                            Cancelar
                        </button>
                        <button type="submit" class="inline-flex justify-center items-center rounded-lg border border-transparent bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                            {{ $marcaId ? 'Actualizar Marca' : 'Guardar Marca' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
