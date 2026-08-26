<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-900">Empresas</h3>
        <button wire:click="create" class="inline-flex items-center gap-1 px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover">
            + Nueva empresa
        </button>
    </div>

    @if ($showForm)
        <form wire:submit="save" class="bg-white border border-slate-200 rounded-lg p-6 mb-6 space-y-4">
            <div>
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Nombre</label>
                <input type="text" wire:model="name" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                @error('name') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">RFC</label>
                    <input type="text" wire:model="rfc" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                </div>
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Giro / Industria</label>
                    <input type="text" wire:model="industry" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                </div>
            </div>
            <div>
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Notas</label>
                <textarea wire:model="notes" rows="3" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent"></textarea>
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
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Nombre</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">RFC</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Giro</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($companies as $company)
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ $company->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $company->rfc ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $company->industry ?? '—' }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            @can('manage', auth()->user()->currentTeam)
                                <button wire:click="delete({{ $company->id }})" wire:confirm="¿Eliminar esta empresa?" class="text-rose-600 hover:text-rose-800">
                                    Eliminar
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">
                            Aún no has agregado ninguna empresa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $companies->links() }}
    </div>
  </div>
</div>
