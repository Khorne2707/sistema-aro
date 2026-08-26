<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-lg font-semibold text-slate-900">Campañas</h3>
        <button wire:click="create" class="inline-flex items-center gap-1 px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover">
            + Nueva campaña
        </button>
    </div>
    <p class="text-sm text-slate-500 mb-6 max-w-2xl">
        Planea tus campañas y usa la IA para redactar el copy del anuncio. Publicar el anuncio de verdad en Meta o Google Ads requiere conectar esas cuentas más adelante — por ahora este espacio es para planear y dejar el copy listo.
    </p>

    @if ($showForm)
        <form wire:submit="save" class="bg-white border border-slate-200 rounded-lg p-6 mb-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Nombre de la campaña</label>
                    <input type="text" wire:model="name" placeholder="Ej. Lanzamiento primavera" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    @error('name') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Canal</label>
                    <select wire:model="channel" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                        <option value="meta">Meta (Facebook / Instagram)</option>
                        <option value="google">Google Ads</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Objetivo</label>
                    <input type="text" wire:model="objective" placeholder="Ej. generar prospectos" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                </div>
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Presupuesto (MXN)</label>
                    <input type="number" step="0.01" min="0" wire:model="budget" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Inicio</label>
                        <input type="date" wire:model="starts_at" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    </div>
                    <div>
                        <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Fin</label>
                        <input type="date" wire:model="ends_at" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    </div>
                </div>
            </div>

            <div class="border border-slate-200 rounded-md p-4">
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Generar copy con IA (opcional)</label>
                <div class="flex gap-2">
                    <input type="text" wire:model="brief" placeholder="Ej. promoción de fin de semana para departamentos en preventa" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    <button
                        type="button"
                        wire:click="draftWithAi"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-md font-medium text-sm text-slate-700 shadow-sm hover:bg-slate-50 disabled:opacity-50 whitespace-nowrap"
                    >
                        <span wire:loading.remove wire:target="draftWithAi">Generar</span>
                        <span wire:loading wire:target="draftWithAi">Generando…</span>
                    </button>
                </div>
                @if ($draftError)
                    <p class="mt-2 text-sm text-rose-600">{{ $draftError }}</p>
                @endif
            </div>

            <div>
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Copy del anuncio</label>
                <textarea wire:model="content" rows="4" placeholder="Título y cuerpo del anuncio..." class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover">
                    Guardar
                </button>
                <button type="button" wire:click="$set('showForm', false)" class="text-sm text-slate-500 hover:text-slate-700">
                    Cancelar
                </button>
            </div>
        </form>
    @endif

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Campaña</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Canal</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Presupuesto</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Fechas</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Estado</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($campaigns as $campaign)
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ $campaign->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500 capitalize">{{ $campaign->channel }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $campaign->budget ? '$'.number_format($campaign->budget, 0) : '—' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            @if ($campaign->starts_at || $campaign->ends_at)
                                {{ $campaign->starts_at?->format('d/m/Y') ?? '—' }} - {{ $campaign->ends_at?->format('d/m/Y') ?? '—' }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <select onchange="@this.call('updateStatus', {{ $campaign->id }}, this.value)" class="rounded-full border-0 py-0.5 pl-2 pr-6 font-mono text-[10px] font-medium uppercase tracking-wider focus:ring-2 focus:ring-accent {{ match($campaign->status) {
                                'activa' => 'bg-emerald-50 text-emerald-700',
                                'pausada' => 'bg-amber-50 text-amber-700',
                                'finalizada' => 'bg-slate-100 text-slate-500',
                                default => 'bg-sky-50 text-sky-700',
                            } }}">
                                <option value="planeada" @selected($campaign->status === 'planeada')>Planeada</option>
                                <option value="activa" @selected($campaign->status === 'activa')>Activa</option>
                                <option value="pausada" @selected($campaign->status === 'pausada')>Pausada</option>
                                <option value="finalizada" @selected($campaign->status === 'finalizada')>Finalizada</option>
                            </select>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            @can('manage', auth()->user()->currentTeam)
                                <button wire:click="delete({{ $campaign->id }})" wire:confirm="¿Eliminar esta campaña?" class="text-rose-600 hover:text-rose-800">
                                    Eliminar
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                            Aún no has creado ninguna campaña.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
  </div>
</div>
