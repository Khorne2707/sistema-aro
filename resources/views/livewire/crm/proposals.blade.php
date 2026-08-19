<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-6">Propuestas</h3>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contacto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creada</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($proposals as $proposal)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <a href="{{ route('crm.proposals.show', $proposal) }}" class="text-indigo-600 hover:underline">{{ $proposal->title }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $proposal->contact->name }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span @class([
                                'px-2 py-1 rounded-full text-xs font-medium capitalize',
                                'bg-gray-100 text-gray-700' => $proposal->status === 'draft',
                                'bg-blue-100 text-blue-700' => $proposal->status === 'sent',
                                'bg-green-100 text-green-700' => $proposal->status === 'accepted',
                                'bg-red-100 text-red-700' => $proposal->status === 'rejected',
                            ])>{{ $proposal->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $proposal->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('crm.proposals.show', $proposal) }}" class="text-indigo-600 hover:underline">Abrir</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                            Aún no has creado ninguna propuesta. Crea una desde la ficha de un contacto.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $proposals->links() }}
    </div>
  </div>
</div>
