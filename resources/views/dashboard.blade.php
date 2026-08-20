<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900">
                    Hola, {{ Auth::user()->name }} 👋
                </h3>
                <p class="text-sm text-gray-500">
                    Empresa activa: {{ Auth::user()->currentTeam->name }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <a href="{{ route('crm.companies.index') }}" class="bg-white border border-gray-200 rounded-lg p-6 hover:border-indigo-400 transition">
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Empresas</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ Auth::user()->currentTeam->companies()->count() }}</p>
                    <p class="mt-1 text-sm text-indigo-600">Ver empresas &rarr;</p>
                </a>

                <a href="{{ route('crm.contacts.index') }}" class="bg-white border border-gray-200 rounded-lg p-6 hover:border-indigo-400 transition">
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Contactos</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ Auth::user()->currentTeam->contacts()->count() }}</p>
                    <p class="mt-1 text-sm text-indigo-600">Ver contactos &rarr;</p>
                </a>

                <a href="{{ route('crm.deals.index') }}" class="bg-white border border-gray-200 rounded-lg p-6 hover:border-indigo-400 transition">
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Negocios abiertos</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ Auth::user()->currentTeam->deals()->where('status', 'open')->count() }}</p>
                    <p class="mt-1 text-sm text-indigo-600">Ver pipeline &rarr;</p>
                </a>

                <a href="{{ route('crm.proposals.index') }}" class="bg-white border border-gray-200 rounded-lg p-6 hover:border-indigo-400 transition">
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Propuestas</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ Auth::user()->currentTeam->proposals()->count() }}</p>
                    <p class="mt-1 text-sm text-indigo-600">Ver propuestas &rarr;</p>
                </a>

                <a href="{{ route('crm.reports.index') }}" class="bg-white border border-gray-200 rounded-lg p-6 hover:border-indigo-400 transition">
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Reportes</p>
                    <p class="mt-2 text-sm text-indigo-600">Ver reportes y estadísticas &rarr;</p>
                </a>

                <div class="bg-gray-50 border border-gray-200 border-dashed rounded-lg p-6">
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Bandeja de mensajes</p>
                    <p class="mt-2 text-sm text-gray-500">Pendiente de activación (WhatsApp / Instagram / Messenger)</p>
                </div>
            </div>

            <div class="mt-8 bg-white border border-gray-200 rounded-lg p-6">
                <p class="text-sm text-gray-500">
                    Los Empleados Digitales con IA (sugerencia de mensajes y generación de propuestas) están disponibles dentro de cada contacto, pero necesitan que se configure la clave de la API de Anthropic para poder responder.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
