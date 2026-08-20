<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <h3 class="text-lg font-semibold text-slate-900 mb-6">Propuestas</h3>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Título</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Contacto</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Estado</th>
                    <th class="px-6 py-3 text-left font-mono text-xs font-medium uppercase tracking-wider text-slate-500">Creada</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($proposals as $proposal)
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">
                            <a href="{{ route('crm.proposals.show', $proposal) }}" class="text-accent hover:underline">{{ $proposal->title }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $proposal->contact->name }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span @class([
                                'px-2 py-1 rounded-full font-mono text-xs font-medium capitalize',
                                'bg-slate-100 text-slate-600' => $proposal->status === 'draft',
                                'bg-sky-100 text-sky-700' => $proposal->status === 'sent',
                                'bg-emerald-100 text-emerald-700' => $proposal->status === 'accepted',
                                'bg-rose-100 text-rose-700' => $proposal->status === 'rejected',
                            ])>{{ $proposal->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $proposal->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('crm.proposals.show', $proposal) }}" class="text-accent hover:underline">Abrir</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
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
