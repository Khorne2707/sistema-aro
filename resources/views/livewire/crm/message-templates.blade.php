<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-lg font-semibold text-slate-900">Mensajes Automáticos</h3>
        @can('manage', auth()->user()->currentTeam)
            <button wire:click="create" class="inline-flex items-center gap-1 px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover">
                + Nueva plantilla
            </button>
        @endcan
    </div>
    <p class="text-sm text-slate-500 mb-6 max-w-2xl">
        Estas plantillas se envían solas por WhatsApp cuando ocurre el evento que elijas — por ejemplo, en cuanto entra un contacto nuevo. Usa <code class="font-mono text-xs bg-slate-100 px-1 py-0.5 rounded">@{{nombre}}</code>, <code class="font-mono text-xs bg-slate-100 px-1 py-0.5 rounded">@{{telefono}}</code> o <code class="font-mono text-xs bg-slate-100 px-1 py-0.5 rounded">@{{empresa}}</code> dentro del mensaje para personalizarlo.
    </p>

    <div class="mb-6 flex items-start gap-3 bg-white border border-slate-200 rounded-lg p-5">
        <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-amber-50">
            <svg class="size-3.5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
        </span>
        <p class="text-sm text-slate-600">
            <span class="font-medium text-slate-900">Modo simulación.</span> El canal de WhatsApp todavía no está conectado, así que estos mensajes se generan y quedan registrados en cada contacto, pero no se envían de verdad todavía. En cuanto se conecte WhatsApp, empiezan a salir sin tocar nada aquí.
        </p>
    </div>

    @if ($showForm)
        <form wire:submit="save" class="bg-white border border-slate-200 rounded-lg p-6 mb-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Nombre de la plantilla</label>
                    <input type="text" wire:model="name" placeholder="Ej. Bienvenida a nuevo prospecto" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    @error('name') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Se envía cuando</label>
                    <select wire:model.live="trigger" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                        <option value="contact_created">Se crea un contacto nuevo</option>
                        <option value="follow_up_status">El contacto entra a un estado de seguimiento</option>
                    </select>
                </div>
            </div>

            @if ($trigger === 'follow_up_status')
                <div class="grid grid-cols-2 gap-4 bg-slate-50 border border-slate-200 rounded-md p-4">
                    <div>
                        <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Estado</label>
                        <select wire:model="target_status" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                            <option value="nuevo_prospecto">Nuevo prospecto</option>
                            <option value="sin_contestar">Sin contestar</option>
                            <option value="en_proceso_venta">En proceso de venta</option>
                        </select>
                        @error('target_status') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Repetir cada (días)</label>
                        <input type="number" min="1" max="90" wire:model="frequency_days" placeholder="Déjalo vacío para enviarlo una sola vez" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                        <p class="mt-1 text-xs text-slate-400">Si lo dejas vacío, se envía una sola vez al entrar al estado. Si pones un número, se reenvía cada esos días mientras el contacto siga en ese estado.</p>
                        @error('frequency_days') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                    </div>
                </div>
            @endif

            <div>
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Canal</label>
                <div class="flex gap-2">
                    <span class="inline-flex items-center gap-2 rounded-md border border-accent bg-accent-subtle px-3 py-1.5 text-sm font-medium text-accent">
                        Texto (WhatsApp)
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-md border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-400">
                        Voz (WhatsApp)
                        <span class="rounded-full bg-amber-50 px-2 py-0.5 font-mono text-[10px] font-medium uppercase tracking-wider text-amber-700">Próximamente</span>
                    </span>
                </div>
            </div>

            <div class="border border-slate-200 rounded-md p-4">
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Generar con IA (opcional)</label>
                <div class="flex gap-2">
                    <input type="text" wire:model="brief" placeholder="Ej. mensaje de bienvenida para un prospecto de bienes raíces" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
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
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Mensaje</label>
                <textarea wire:model="content" rows="4" placeholder="Hola @{{nombre}}, gracias por tu interés..." class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent"></textarea>
                @error('content') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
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
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Plantilla</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Se envía cuando</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Estado</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($templates as $template)
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ $template->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            @if ($template->trigger === 'contact_created')
                                Contacto nuevo
                            @else
                                {{ match($template->target_status) {
                                    'sin_contestar' => 'Sin contestar',
                                    'en_proceso_venta' => 'En proceso de venta',
                                    default => 'Nuevo prospecto',
                                } }}
                                @if ($template->frequency_days)
                                    · cada {{ $template->frequency_days }} {{ $template->frequency_days === 1 ? 'día' : 'días' }}
                                @endif
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @can('manage', auth()->user()->currentTeam)
                                <button wire:click="toggleActive({{ $template->id }})" class="rounded-full px-2 py-0.5 font-mono text-[10px] font-medium uppercase tracking-wider {{ $template->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $template->is_active ? 'Activa' : 'Pausada' }}
                                </button>
                            @else
                                <span class="rounded-full px-2 py-0.5 font-mono text-[10px] font-medium uppercase tracking-wider {{ $template->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $template->is_active ? 'Activa' : 'Pausada' }}
                                </span>
                            @endcan
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            @can('manage', auth()->user()->currentTeam)
                                <button wire:click="delete({{ $template->id }})" wire:confirm="¿Eliminar esta plantilla?" class="text-rose-600 hover:text-rose-800">
                                    Eliminar
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">
                            Aún no has creado ninguna plantilla de mensaje automático.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
  </div>
</div>
