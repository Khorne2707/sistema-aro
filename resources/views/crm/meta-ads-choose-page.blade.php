<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 rounded-lg p-6">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('¿Qué Página quieres conectar?') }}</h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ __('Tu cuenta de Facebook administra varias Páginas. Elige la que va a recibir leads de Meta Ads en Sistema ARO.') }}
                </p>

                <div class="mt-5 space-y-3">
                    @foreach ($pages as $page)
                        <form method="POST" action="{{ route('crm.meta-oauth.select-page') }}">
                            @csrf
                            <input type="hidden" name="page_id" value="{{ $page['id'] }}">
                            <button type="submit" class="w-full flex items-center justify-between rounded-md border border-slate-200 px-4 py-3 text-start hover:border-accent hover:bg-slate-50 transition">
                                <span>
                                    <span class="block text-sm font-medium text-slate-900">{{ $page['name'] }}</span>
                                    <span class="block text-xs text-slate-500">ID: {{ $page['id'] }}</span>
                                </span>
                                <svg class="size-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                            </button>
                        </form>
                    @endforeach
                </div>

                <a href="{{ route('crm.meta-ads.index') }}" class="mt-5 inline-block text-sm text-slate-500 underline">
                    {{ __('Cancelar') }}
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
