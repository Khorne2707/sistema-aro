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

        @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::passkeys()))
            <div class="relative mt-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="bg-white px-2 text-slate-400">{{ __('o') }}</span>
                </div>
            </div>

            <button
                type="button"
                id="passkey-login-btn"
                class="mt-6 w-full inline-flex justify-center items-center gap-2 px-4 py-2 border border-slate-300 rounded-md font-semibold text-sm text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a4 4 0 0 0-4 4c0 1.5.8 2.8 2 3.5V15l-2 2 2 2-2 2h4v-6.5c1.2-.7 2-2 2-3.5a4 4 0 0 0-2-6.5"/></svg>
                {{ __('Iniciar sesión con llave de acceso') }}
            </button>
            <p id="passkey-login-error" class="mt-2 text-center text-sm text-rose-600 hidden"></p>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const btn = document.getElementById('passkey-login-btn');
                    const errorEl = document.getElementById('passkey-login-error');

                    btn?.addEventListener('click', async () => {
                        errorEl.classList.add('hidden');
                        btn.disabled = true;

                        try {
                            const remember = document.getElementById('remember_me')?.checked ?? false;
                            const response = await window.Passkeys.verify({ remember });
                            window.location.href = response?.redirect || '{{ route('dashboard') }}';
                        } catch (e) {
                            errorEl.textContent = @json(__('No se pudo iniciar sesión con esa llave. Intenta de nuevo o usa tu contraseña.'));
                            errorEl.classList.remove('hidden');
                            btn.disabled = false;
                        }
                    });
                });
            </script>
        @endif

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
