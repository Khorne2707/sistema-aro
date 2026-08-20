<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            {{ __('Panel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between bg-white border border-slate-200 rounded-lg p-6">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">
                        Hola, {{ Auth::user()->name }}
                    </h3>
                    <p class="text-sm text-slate-500">
                        Empresa activa: {{ Auth::user()->currentTeam->name }}
                    </p>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 font-mono text-xs font-medium text-emerald-700">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                    Sistema operativo
                </span>
            </div>

            <h4 class="mb-3 font-mono text-xs font-medium uppercase tracking-wider text-slate-400">Resumen general</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <a href="{{ route('crm.companies.index') }}" class="bg-white border border-slate-200 rounded-lg p-6 hover:border-accent transition">
                    <p class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400">Empresas</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ Auth::user()->currentTeam->companies()->count() }}</p>
                    <p class="mt-1 text-sm text-accent">Ver empresas &rarr;</p>
                </a>

                <a href="{{ route('crm.contacts.index') }}" class="bg-white border border-slate-200 rounded-lg p-6 hover:border-accent transition">
                    <p class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400">Contactos</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ Auth::user()->currentTeam->contacts()->count() }}</p>
                    <p class="mt-1 text-sm text-accent">Ver contactos &rarr;</p>
                </a>

                <a href="{{ route('crm.deals.index') }}" class="bg-white border border-slate-200 rounded-lg p-6 hover:border-accent transition">
                    <p class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400">Negocios abiertos</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ Auth::user()->currentTeam->deals()->where('status', 'open')->count() }}</p>
                    <p class="mt-1 text-sm text-accent">Ver pipeline &rarr;</p>
                </a>

                <a href="{{ route('crm.proposals.index') }}" class="bg-white border border-slate-200 rounded-lg p-6 hover:border-accent transition">
                    <p class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400">Propuestas</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ Auth::user()->currentTeam->proposals()->count() }}</p>
                    <p class="mt-1 text-sm text-accent">Ver propuestas &rarr;</p>
                </a>

                <a href="{{ route('crm.reports.index') }}" class="bg-white border border-slate-200 rounded-lg p-6 hover:border-accent transition">
                    <p class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400">Reportes</p>
                    <p class="mt-2 text-sm text-slate-500">Analítica y estadísticas</p>
                    <p class="mt-2 text-sm text-accent">Ver reportes y estadísticas &rarr;</p>
                </a>

                <a href="{{ route('crm.inbox.index') }}" class="bg-white border border-slate-200 rounded-lg p-6 hover:border-accent transition">
                    <div class="flex items-center justify-between">
                        <p class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400">Bandeja de mensajes</p>
                        <span class="rounded-full bg-amber-50 px-2 py-0.5 font-mono text-[10px] font-medium uppercase tracking-wider text-amber-700">Pendiente</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-500">WhatsApp &middot; Instagram &middot; Messenger</p>
                    <p class="mt-2 text-sm text-accent">Ir a mensajes &rarr;</p>
                </a>
            </div>

            <div class="mt-8 flex items-start gap-3 bg-white border border-slate-200 rounded-lg p-6">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-accent/10">
                    <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3z"/></svg>
                </span>
                <p class="text-sm text-slate-600">
                    <span class="font-medium text-slate-900">Empleados Digitales con IA</span> — la sugerencia de mensajes y generación de propuestas están disponibles dentro de cada contacto.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
