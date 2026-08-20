<div class="py-12">
  <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('crm.proposals.index') }}" class="text-sm text-accent hover:underline">&larr; Volver a propuestas</a>
            <p class="text-sm text-slate-500 mt-1">Para: {{ $proposal->contact->name }}</p>
        </div>
        <div class="flex items-center gap-3">
            <select onchange="@this.call('updateStatus', this.value)" class="text-sm border-slate-300 rounded-md focus:border-accent focus:ring-accent">
                <option value="draft" @selected($proposal->status === 'draft')>Borrador</option>
                <option value="sent" @selected($proposal->status === 'sent')>Enviada</option>
                <option value="accepted" @selected($proposal->status === 'accepted')>Aceptada</option>
                <option value="rejected" @selected($proposal->status === 'rejected')>Rechazada</option>
            </select>
            <a href="{{ route('crm.proposals.pdf', $proposal) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-300 rounded-md font-medium text-sm text-slate-700 shadow-sm hover:bg-slate-50">
                Descargar PDF
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg p-6">
        <form wire:submit="save" class="space-y-4">
            <div>
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Título</label>
                <input type="text" wire:model="title" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                @error('title') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Contenido</label>
                <textarea wire:model="content" rows="20" class="block w-full border-slate-300 rounded-md shadow-sm font-mono text-sm focus:border-accent focus:ring-accent"></textarea>
            </div>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover">
                Guardar
            </button>
            <span x-data="{ shown: false }" x-on:saved.window="shown = true; setTimeout(() => shown = false, 2000)" x-show="shown" class="inline-flex items-center gap-1 text-sm text-emerald-700 ml-3">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                Guardado
            </span>
        </form>
    </div>
  </div>
</div>
