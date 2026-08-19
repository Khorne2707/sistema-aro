<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Contactos</h3>
        <button wire:click="create" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
            Nuevo contacto
        </button>
    </div>

    @if ($showForm)
        <form wire:submit="save" class="bg-white border border-gray-200 rounded-lg p-6 mb-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Empresa</label>
                    <select wire:model="company_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">— Sin empresa —</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" wire:model="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Teléfono / WhatsApp</label>
                    <input type="text" wire:model="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Origen</label>
                <input type="text" wire:model="source" placeholder="Ej. WhatsApp, formulario web, referido" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Guardar
                </button>
                <button type="button" wire:click="$set('showForm', false)" class="text-sm text-gray-600">
                    Cancelar
                </button>
            </div>
        </form>
    @endif

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Empresa</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contacto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Origen</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($contacts as $contact)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <a href="{{ route('crm.contacts.show', $contact) }}" class="text-indigo-600 hover:underline">{{ $contact->name }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $contact->company?->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $contact->email ?? $contact->phone ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $contact->source ?? '—' }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <button wire:click="delete({{ $contact->id }})" wire:confirm="¿Eliminar este contacto?" class="text-red-600 hover:text-red-800">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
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
