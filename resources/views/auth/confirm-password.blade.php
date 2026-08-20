<x-guest-layout>
    <x-authentication-card title="Confirma tu contraseña" subtitle="Automatización de negocios">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-4 text-sm text-slate-600">
            {{ __('Esta es un área segura de la aplicación. Confirma tu contraseña antes de continuar.') }}
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div>
                <x-label for="password" value="{{ __('Contraseña') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" autofocus />
            </div>

            <x-button class="w-full justify-center mt-6">
                {{ __('Confirmar') }}
            </x-button>
        </form>
    </x-authentication-card>
</x-guest-layout>
