<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-900">Contactos</h3>
        <button wire:click="create" class="inline-flex items-center gap-1 px-4 py-2 bg-accent border border-transparent rounded-md font-medium text-sm text-white hover:bg-accent-hover">
            + Nuevo contacto
        </button>
    </div>

    @if ($showForm)
        <form wire:submit="save" class="bg-white border border-slate-200 rounded-lg p-6 mb-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Nombre</label>
                    <input type="text" wire:model="name" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                    @error('name') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Empresa</label>
                    <select wire:model="company_id" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                        <option value="">— Sin empresa —</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Email</label>
                    <input type="email" wire:model="email" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                </div>
                <div>
                    <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Teléfono / WhatsApp</label>
                    <input type="text" wire:model="phone" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
                </div>
            </div>
            <div>
                <label class="block font-mono text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">Origen</label>
                <input type="text" wire:model="source" placeholder="Ej. WhatsApp, formulario web, referido" class="block w-full border-slate-300 rounded-md shadow-sm focus:border-accent focus:ring-accent">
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
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Empresa</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Contacto</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Origen</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Estado</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($contacts as $contact)
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">
                            <a href="{{ route('crm.contacts.show', $contact) }}" class="text-accent hover:underline">{{ $contact->name }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $contact->company?->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $contact->email ?? $contact->phone ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $contact->source ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm">
                            <select onchange="@this.call('updateFollowUpStatus', {{ $contact->id }}, this.value)" class="rounded-full border-0 py-0.5 pl-2 pr-6 font-mono text-[10px] font-medium uppercase tracking-wider focus:ring-2 focus:ring-accent {{ match($contact->follow_up_status) {
                                'sin_contestar' => 'bg-amber-50 text-amber-700',
                                'en_proceso_venta' => 'bg-emerald-50 text-emerald-700',
                                default => 'bg-sky-50 text-sky-700',
                            } }}">
                                <option value="nuevo_prospecto" @selected($contact->follow_up_status === 'nuevo_prospecto')>Nuevo prospecto</option>
                                <option value="sin_contestar" @selected($contact->follow_up_status === 'sin_contestar')>Sin contestar</option>
                                <option value="en_proceso_venta" @selected($contact->follow_up_status === 'en_proceso_venta')>En proceso de venta</option>
                            </select>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            @can('manage', auth()->user()->currentTeam)
                                <button wire:click="delete({{ $contact->id }})" wire:confirm="¿Eliminar este contacto?" class="text-rose-600 hover:text-rose-800">
                                    Eliminar
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                            Aún no has agregado ningún contacto.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $contacts->links() }}
    </div>
  </div>
</div>
