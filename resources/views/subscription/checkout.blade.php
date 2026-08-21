<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Activa tu suscripción') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 text-center">
                <h3 class="text-lg font-semibold text-slate-900">
                    Prueba Sistema ARO gratis por 14 días
                </h3>
                <p class="mt-2 text-slate-600">
                    Para acceder al dashboard necesitas una suscripción activa. No se te cobrará hasta que termine tu período de prueba.
                </p>

                <div class="mt-6 rounded-md border border-slate-200 bg-slate-50 p-4 text-left">
                    <p class="text-sm text-slate-600">
                        <span class="font-medium text-slate-900">¿Eres empleado de una empresa que ya usa Sistema ARO?</span>
                        No necesitas pagar tú mismo: pide a tu administrador que te cree una cuenta desde
                        <span class="font-medium text-slate-900">Configuración de la Empresa &rarr; Crear Cuenta Nueva</span>.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <form method="POST" action="{{ route('subscription.store') }}" class="border border-slate-200 rounded-lg p-6">
                        @csrf
                        <input type="hidden" name="plan" value="monthly">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Mensual</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">$2,999 <span class="text-base font-normal text-slate-500">MXN/mes</span></p>
                        <button type="submit" class="mt-6 w-full inline-flex items-center justify-center px-6 py-3 bg-accent border border-transparent rounded-md font-semibold text-white hover:bg-accent-hover">
                            Elegir mensual
                        </button>
                    </form>

                    <form method="POST" action="{{ route('subscription.store') }}" class="border-2 border-accent rounded-lg p-6 relative">
                        @csrf
                        <input type="hidden" name="plan" value="yearly">
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-accent text-white text-xs font-semibold px-3 py-1 rounded-full">2 meses gratis</span>
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Anual</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">$29,990 <span class="text-base font-normal text-slate-500">MXN/año</span></p>
                        <button type="submit" class="mt-6 w-full inline-flex items-center justify-center px-6 py-3 bg-accent border border-transparent rounded-md font-semibold text-white hover:bg-accent-hover">
                            Elegir anual
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
