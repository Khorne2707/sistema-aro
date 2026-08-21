<x-guest-layout>
    <x-authentication-card title="Bienvenido a ARO" subtitle="Automatización de negocios">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-emerald-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Correo electrónico') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Contraseña') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-slate-600">{{ __('Recuérdame') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-accent hover:text-accent-hover rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
            </div>

            <x-button class="w-full justify-center mt-6">
                {{ __('Iniciar sesión') }}
            </x-button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            {{ __('¿Tu empresa todavía no tiene cuenta?') }}
            <a
                href="https://wa.me/527712996058?text={{ rawurlencode('Hola, quiero crear una cuenta nueva de Sistema ARO para mi empresa.') }}"
                target="_blank"
                rel="noopener"
                class="font-medium text-accent hover:text-accent-hover"
            >
                {{ __('Contáctanos') }}
            </a>
        </p>
    </x-authentication-card>
</x-guest-layout>
