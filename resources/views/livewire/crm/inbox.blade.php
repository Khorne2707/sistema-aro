<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <h3 class="text-lg font-semibold text-slate-900 mb-6">Bandeja de Mensajes</h3>

    @if (! $team->chatwoot_account_id)
        <div class="bg-white border border-slate-200 rounded-lg p-8 text-center">
            <p class="text-slate-600 mb-4">
                Activa la bandeja unificada para leer, responder y filtrar mensajes de WhatsApp, Instagram y Facebook Messenger de tus clientes.
            </p>
            <button
                wire:click="activate"
                wire:loading.attr="disabled"
                class="inline-flex items-center px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="activate">Activar bandeja de mensajes</span>
                <span wire:loading wire:target="activate">Activando…</span>
            </button>
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-lg p-6 mb-6 flex items-center justify-between">
            <p class="text-sm text-slate-600">
                Tu bandeja está activa. Ábrela para conectar tus canales (WhatsApp, Instagram, Messenger) y responder mensajes.
            </p>
            <button wire:click="open" class="inline-flex items-center px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover whitespace-nowrap">
                Abrir bandeja &rarr;
            </button>
        </div>

        @if ($chatbot)
            <div class="bg-white border border-slate-200 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-semibold text-slate-900">Chatbot Automático</h4>
                        <p class="text-sm text-slate-500 mt-1">
                            Responde solo los mensajes que llegan, imitando el tono real con el que tu equipo ya contesta. Si no está seguro de la respuesta, deja la conversación marcada como "Necesita respuesta" para que un humano la tome.
                        </p>
                    </div>
                    <button wire:click="toggleChatbot" class="rounded-full px-3 py-1 font-mono text-[10px] font-medium uppercase tracking-wider whitespace-nowrap {{ $chatbot->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $chatbot->is_active ? 'Activo' : 'Apagado' }}
                    </button>
                </div>
                <div class="mt-4 flex items-start gap-3 bg-amber-50 border border-amber-100 rounded-md p-3">
                    <svg class="size-4 shrink-0 mt-0.5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
                    <p class="text-xs text-amber-800">
                        Mientras el canal de WhatsApp no esté conectado de verdad, las respuestas del bot se generan y quedan registradas, pero no se envían todavía.
                    </p>
                </div>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Contacto</th>
                        <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Canal</th>
                        <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Último mensaje</th>
                        <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Estado</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($conversations as $conversation)
                        <tr>
                            <td class="px-6 py-4 text-sm text-slate-900">{{ $conversation->contact_name ?? $conversation->contact?->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500 capitalize">{{ $conversation->channel ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $conversation->last_message_preview ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500 capitalize">{{ $conversation->status }}</td>
                            <td class="px-6 py-4 text-right text-sm">
                                @if ($conversation->needs_reply)
                                    <span class="rounded-full bg-amber-50 px-2 py-0.5 font-mono text-[10px] font-medium uppercase tracking-wider text-amber-700">
                                        Necesita respuesta
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                Sin conversaciones todavía. Conecta un canal desde la bandeja para empezar a recibir mensajes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
  </div>
</div>
