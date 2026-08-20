<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <h3 class="text-lg font-semibold text-slate-900 mb-6">Negocios — {{ $pipeline->name ?? 'Pipeline de Ventas' }}</h3>

    @if ($pipeline)
        @php $dotColors = ['bg-slate-400', 'bg-sky-500', 'bg-accent', 'bg-amber-500', 'bg-emerald-500']; @endphp
        <div class="flex gap-4 overflow-x-auto pb-4">
            @foreach ($pipeline->stages as $index => $stage)
                <div class="flex-shrink-0 w-72 bg-slate-50 border border-slate-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                            <span class="size-1.5 rounded-full {{ $dotColors[$index % count($dotColors)] }}"></span>
                            {{ $stage->name }}
                        </h4>
                        <span class="font-mono text-xs text-slate-400">{{ $stage->deals->count() }}</span>
                    </div>

                    <div class="space-y-3">
                        @forelse ($stage->deals as $deal)
                            <div class="bg-white border border-slate-200 rounded-md p-3">
                                <p class="text-sm font-medium text-slate-900">{{ $deal->title }}</p>
                                <p class="text-xs text-slate-500">{{ $deal->contact->name }}</p>
                                @if ($deal->value)
                                    <p class="mt-1 font-mono text-xs font-medium text-accent">${{ number_format($deal->value, 2) }} MXN</p>
                                @endif

                                <select
                                    class="mt-2 w-full text-xs border-slate-300 rounded-md focus:border-accent focus:ring-accent"
                                    onchange="@this.call('moveStage', {{ $deal->id }}, this.value)"
                                >
                                    @foreach ($pipeline->stages as $s)
                                        <option value="{{ $s->id }}" @selected($s->id === $stage->id)>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Sin negocios en esta etapa.</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-slate-500">No hay un pipeline configurado para tu empresa todavía.</p>
    @endif
  </div>
</div>
