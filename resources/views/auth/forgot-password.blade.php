<x-guest-layout>
    <x-authentication-card title="Recuperar contraseña" subtitle="Automatización de negocios">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-4 text-sm text-slate-600">
            {{ __('¿Olvidaste tu contraseña? No hay problema. Solo indícanos tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña y elegir una nueva.') }}
        </div>

        @session('status')
            <div class="mb-4 font-medium text-sm text-emerald-600">
                {{ $value }}
            </div>
        @endsession

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="block">
                <x-label for="email" value="{{ __('Correo electrónico') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <x-button class="w-full justify-center mt-6">
                {{ __('Enviar enlace para restablecer contraseña') }}
            </x-button>
        </form>
    </x-authentication-card>
</x-guest-layout>
