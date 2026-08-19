<div class="py-12">
  <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('crm.proposals.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Volver a propuestas</a>
            <p class="text-sm text-gray-500 mt-1">Para: {{ $proposal->contact->name }}</p>
        </div>
        <div class="flex items-center gap-3">
            <select onchange="@this.call('updateStatus', this.value)" class="text-sm border-gray-300 rounded-md">
                <option value="draft" @selected($proposal->status === 'draft')>Borrador</option>
                <option value="sent" @selected($proposal->status === 'sent')>Enviada</option>
                <option value="accepted" @selected($proposal->status === 'accepted')>Aceptada</option>
                <option value="rejected" @selected($proposal->status === 'rejected')>Rechazada</option>
            </select>
            <a href="{{ route('crm.proposals.pdf', $proposal) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-900">
                Descargar PDF
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <form wire:submit="save" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Título</label>
                <input type="text" wire:model="title" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('title') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Contenido</label>
                <textarea wire:model="content" rows="20" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm font-mono text-sm"></textarea>
            </div>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                Guardar
            </button>
            <span x-data="{ shown: false }" x-on:saved.window="shown = true; setTimeout(() => shown = false, 2000)" x-show="shown" class="text-sm text-green-700 ml-3">Guardado ✓</span>
        </form>
    </div>
  </div>
</div>
