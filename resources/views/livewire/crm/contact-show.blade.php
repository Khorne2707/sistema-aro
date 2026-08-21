<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="mb-6 flex items-start justify-between gap-4 flex-wrap">
        <div>
            <a href="{{ route('crm.contacts.index') }}" class="text-sm text-accent hover:underline">&larr; Volver a contactos</a>
            <h3 class="text-2xl font-semibold text-slate-900 mt-2">{{ $contact->name }}</h3>
            <p class="text-sm text-slate-500">
                {{ $contact->company?->name ?? 'Sin empresa' }} ·
                {{ $contact->email ?? '—' }} ·
                {{ $contact->phone ?? '—' }}
            </p>
        </div>
        <div>
            <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-400 mb-1">Estado de seguimiento</label>
            <select onchange="@this.call('updateFollowUpStatus', this.value)" class="text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                <option value="nuevo_prospecto" @selected($contact->follow_up_status === 'nuevo_prospecto')>Nuevo prospecto</option>
                <option value="sin_contestar" @selected($contact->follow_up_status === 'sin_contestar')>Sin contestar</option>
                <option value="en_proceso_venta" @selected($contact->follow_up_status === 'en_proceso_venta')>En proceso de venta</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Negocios --}}
        <div class="bg-white border border-slate-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-semibold text-slate-900">Negocios</h4>
                <button wire:click="$set('showDealForm', true)" class="text-sm font-medium text-accent hover:text-accent-hover">
                    + Nuevo negocio
                </button>
            </div>

            @if ($showDealForm)
                <form wire:submit="createDeal" class="space-y-3 mb-4 border-b border-slate-200 pb-4">
                    <div>
                        <input type="text" wire:model="deal_title" placeholder="Título del negocio" class="block w-full text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                        @error('deal_title') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <input type="number" step="0.01" wire:model="deal_value" placeholder="Valor estimado (MXN)" class="block w-full text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="text-xs font-semibold text-white bg-accent px-3 py-1.5 rounded-md hover:bg-accent-hover">Guardar</button>
                        <button type="button" wire:click="$set('showDealForm', false)" class="text-xs text-slate-500 hover:text-slate-700">Cancelar</button>
                    </div>
                </form>
            @endif

            <ul class="space-y-2">
                @forelse ($deals as $deal)
                    <li class="flex items-center justify-between text-sm">
                        <span class="text-slate-900">{{ $deal->title }}</span>
                        <span class="text-slate-500">{{ $deal->stage->name }}</span>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Sin negocios todavía.</li>
                @endforelse
            </ul>
        </div>

        {{-- Seguimientos --}}
        <div class="bg-white border border-slate-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-semibold text-slate-900">Seguimientos</h4>
                <button wire:click="$set('showActivityForm', true)" class="text-sm font-medium text-accent hover:text-accent-hover">
                    + Nuevo seguimiento
                </button>
            </div>

            @if ($showActivityForm)
                <form wire:submit="addActivity" class="space-y-3 mb-4 border-b border-slate-200 pb-4">
                    <div class="grid grid-cols-2 gap-3">
                        <select wire:model="type" class="text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                            <option value="nota">Nota</option>
                            <option value="llamada">Llamada</option>
                            <option value="email">Email</option>
                            <option value="whatsapp">WhatsApp</option>
                        </select>
                        <input type="date" wire:model="due_at" class="text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    </div>
                    <textarea wire:model="notes" rows="2" placeholder="Detalle del seguimiento" class="block w-full text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent"></textarea>
                    <div class="flex gap-3">
                        <button type="submit" class="text-xs font-semibold text-white bg-accent px-3 py-1.5 rounded-md hover:bg-accent-hover">Guardar</button>
                        <button type="button" wire:click="$set('showActivityForm', false)" class="text-xs text-slate-500 hover:text-slate-700">Cancelar</button>
                    </div>
                </form>
            @endif

            <ul class="space-y-3">
                @forelse ($activities as $activity)
                    <li class="flex items-start justify-between text-sm {{ $activity->completed_at ? 'opacity-50' : '' }}">
                        <div>
                            <span class="font-medium text-slate-900 capitalize">{{ $activity->type }}</span>
                            @if ($activity->due_at)
                                <span class="text-slate-500"> · vence {{ $activity->due_at->format('d/m/Y') }}</span>
                            @endif
                            @if ($activity->notes)
                                <p class="text-slate-600">{{ $activity->notes }}</p>
                            @endif
                        </div>
                        @unless ($activity->completed_at)
                            <button wire:click="completeActivity({{ $activity->id }})" class="text-xs font-medium text-emerald-700 hover:text-emerald-800 whitespace-nowrap">
                                Marcar completado
                            </button>
                        @endunless
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Sin seguimientos registrados.</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- Propuestas --}}
    <div class="mt-6 bg-white border border-slate-200 rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-semibold text-slate-900">Propuestas</h4>
            <button wire:click="$set('showProposalForm', true)" class="text-sm font-medium text-accent hover:text-accent-hover">
                + Nueva propuesta
            </button>
        </div>

        @if ($showProposalForm)
            <form wire:submit="createProposal" class="space-y-3 mb-4 border-b border-slate-200 pb-4">
                <div>
                    <input type="text" wire:model="proposal_title" placeholder="Título de la propuesta" class="block w-full text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    @error('proposal_title') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <textarea wire:model="proposal_brief" rows="3" placeholder="Brief para generar el borrador con IA (opcional — si lo dejas vacío, se crea en blanco para escribirla tú)" class="block w-full text-sm border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent"></textarea>
                </div>
                @if ($proposalError)
                    <p class="text-sm text-rose-600">{{ $proposalError }}</p>
                @endif
                <div class="flex gap-3">
                    <button type="submit" wire:loading.attr="disabled" class="text-xs font-semibold text-white bg-accent px-3 py-1.5 rounded-md hover:bg-accent-hover disabled:opacity-50">
                        <span wire:loading.remove wire:target="createProposal">Crear propuesta</span>
                        <span wire:loading wire:target="createProposal">Generando…</span>
                    </button>
                    <button type="button" wire:click="$set('showProposalForm', false)" class="text-xs text-slate-500 hover:text-slate-700">Cancelar</button>
                </div>
            </form>
        @endif

        <ul class="space-y-2">
            @forelse ($proposals as $proposal)
                <li class="flex items-center justify-between text-sm">
                    <a href="{{ route('crm.proposals.show', $proposal) }}" class="text-accent hover:underline">{{ $proposal->title }}</a>
                    <span class="text-slate-500 capitalize">{{ $proposal->status }}</span>
                </li>
            @empty
                <li class="text-sm text-slate-500">Sin propuestas todavía.</li>
            @endforelse
        </ul>
    </div>

    {{-- Mensajes automáticos --}}
    <div class="mt-6 bg-white border border-slate-200 rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-semibold text-slate-900">Mensajes automáticos</h4>
            <a href="{{ route('crm.message-templates.index') }}" class="text-sm font-medium text-accent hover:text-accent-hover">
                Administrar plantillas
            </a>
        </div>

        <ul class="space-y-3">
            @forelse ($automatedMessages as $automatedMessage)
                <li class="text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full px-2 py-0.5 font-mono text-[10px] font-medium uppercase tracking-wider {{ match($automatedMessage->status) {
                            'enviado' => 'bg-emerald-50 text-emerald-700',
                            'fallido' => 'bg-rose-50 text-rose-700',
                            default => 'bg-amber-50 text-amber-700',
                        } }}">
                            {{ $automatedMessage->status === 'simulado' ? 'Simulado' : ucfirst($automatedMessage->status) }}
                        </span>
                        <span class="text-slate-400 whitespace-nowrap">{{ $automatedMessage->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-slate-700 mt-1">{{ $automatedMessage->rendered_content }}</p>
                    @if ($automatedMessage->error)
                        <p class="text-rose-600 text-xs mt-1">{{ $automatedMessage->error }}</p>
                    @endif
                </li>
            @empty
                <li class="text-sm text-slate-500">Sin mensajes automáticos todavía.</li>
            @endforelse
        </ul>
    </div>

    {{-- Empleado Digital --}}
    <div class="mt-6 bg-white border border-slate-200 rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h4 class="font-semibold text-slate-900">Asistente de Seguimiento</h4>
                <p class="text-sm text-slate-500">Genera un mensaje de seguimiento sugerido para este contacto con IA.</p>
            </div>
            <button
                wire:click="suggestFollowup"
                wire:loading.attr="disabled"
                class="inline-flex items-center px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover disabled:opacity-50 whitespace-nowrap"
            >
                <span wire:loading.remove wire:target="suggestFollowup">Sugerir mensaje</span>
                <span wire:loading wire:target="suggestFollowup">Generando…</span>
            </button>
        </div>

        @if ($suggestionError)
            <p class="text-sm text-rose-600">{{ $suggestionError }}</p>
        @endif

        @if ($suggestedMessage)
            <div class="bg-slate-50 border border-slate-200 rounded-md p-4 text-sm text-slate-800 whitespace-pre-line">
                {{ $suggestedMessage }}
            </div>
        @endif
    </div>
  </div>
</div>
