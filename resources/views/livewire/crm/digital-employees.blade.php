<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <h3 class="text-lg font-semibold text-slate-900 mb-2">Empleados Digitales</h3>
    <p class="text-sm text-slate-500 mb-6 max-w-2xl">
        Aquí editas las instrucciones (el "cerebro") de cada asistente de IA: cómo debe redactar, qué tono usar, qué reglas seguir. Si algo que genera no te convence, ajusta sus instrucciones aquí — no hace falta tocar nada más.
    </p>

    <div class="space-y-6">
        @foreach ($employees as $employee)
            <div class="bg-white border border-slate-200 rounded-lg p-6">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h4 class="font-semibold text-slate-900">{{ $employee->name }}</h4>
                        <p class="text-sm text-slate-500 mt-0.5">{{ App\Livewire\Crm\DigitalEmployees::TASK_LABELS[$employee->task_type] ?? $employee->task_type }}</p>
                    </div>
                    @can('manage', auth()->user()->currentTeam)
                        <button
                            wire:click="toggleActive({{ $employee->id }})"
                            class="rounded-full px-3 py-1 font-mono text-[10px] font-medium uppercase tracking-wider whitespace-nowrap {{ $employee->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}"
                        >
                            {{ $employee->is_active ? 'Activo' : 'Apagado' }}
                        </button>
                    @else
                        <span class="rounded-full px-3 py-1 font-mono text-[10px] font-medium uppercase tracking-wider whitespace-nowrap {{ $employee->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $employee->is_active ? 'Activo' : 'Apagado' }}
                        </span>
                    @endcan
                </div>

                @if ($editingId === $employee->id && Gate::allows('manage', auth()->user()->currentTeam))
                    <form wire:submit="save" class="mt-4 space-y-4 border-t border-slate-200 pt-4">
                        <div>
                            <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Nombre</label>
                            <input type="text" wire:model="name" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                            @error('name') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Descripción corta</label>
                            <input type="text" wire:model="role_description" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                        </div>
                        <div>
                            <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Instrucciones (system prompt)</label>
                            <textarea wire:model="system_prompt" rows="8" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent font-mono text-[13px]"></textarea>
                            <p class="mt-1 text-xs text-slate-400">Sé específico: tono, reglas que nunca debe romper, información de tu negocio que siempre debe tener presente.</p>
                            @error('system_prompt') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover">
                                Guardar
                            </button>
                            <button type="button" wire:click="cancelEdit" class="text-sm text-slate-500 hover:text-slate-700">
                                Cancelar
                            </button>
                        </div>
                    </form>
                @else
                    <p class="mt-3 text-sm text-slate-600 whitespace-pre-line line-clamp-3">{{ $employee->system_prompt }}</p>
                    @can('manage', auth()->user()->currentTeam)
                        <button wire:click="edit({{ $employee->id }})" class="mt-3 text-sm font-medium text-accent hover:text-accent-hover">
                            Editar instrucciones
                        </button>
                    @endcan
                @endif

                @if ($employee->tasks->isNotEmpty())
                    <div class="mt-5 border-t border-slate-200 pt-4">
                        <p class="font-mono text-[10px] font-medium uppercase tracking-wider text-slate-400 mb-2">Últimas respuestas generadas</p>
                        <div class="space-y-2">
                            @foreach ($employee->tasks as $task)
                                @if ($task->execution?->response_received)
                                    <p class="text-xs text-slate-500 bg-slate-50 rounded-md p-3 line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit($task->execution->response_received, 220) }}
                                    </p>
                                @elseif ($task->execution?->error_message)
                                    <p class="text-xs text-rose-600 bg-rose-50 rounded-md p-3">
                                        Falló: {{ \Illuminate\Support\Str::limit($task->execution->error_message, 160) }}
                                    </p>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
  </div>
</div>
