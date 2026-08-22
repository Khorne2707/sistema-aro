<div class="mt-10 sm:mt-0">
    <x-action-section>
        <x-slot name="title">
            {{ __('Llaves de Acceso') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Inicia sesión con Touch ID, Face ID, Windows Hello o una llave de seguridad física, en vez de tu contraseña. Necesitas confirmar tu contraseña primero.') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                @forelse (Auth::user()->passkeys as $passkey)
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-slate-900">{{ $passkey->name }}</div>
                            <div class="text-xs text-slate-500">
                                {{ $passkey->authenticator ?? __('Llave de acceso') }}
                                &middot; {{ __('agregada el :date', ['date' => $passkey->created_at->format('d/m/Y')]) }}
                            </div>
                        </div>
                        <button
                            type="button"
                            class="text-sm text-rose-600 hover:text-rose-800"
                            data-passkey-delete
                            data-url="{{ route('passkey.destroy', $passkey) }}"
                        >
                            {{ __('Eliminar') }}
                        </button>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">
                        {{ __('No tienes llaves de acceso registradas todavía.') }}
                    </p>
                @endforelse
            </div>

            <div class="mt-6 border-t border-slate-200 pt-6">
                <x-label for="new-passkey-name" value="{{ __('Nombre de la llave (ej. \"iPhone de Jonathan\", \"MacBook\", \"YubiKey\")') }}" />
                <div class="mt-1 flex gap-2">
                    <x-input id="new-passkey-name" type="text" class="block w-full" autocomplete="off" />
                    <x-button type="button" data-passkey-register class="whitespace-nowrap">
                        {{ __('Agregar llave') }}
                    </x-button>
                </div>
                <p data-passkey-error class="mt-2 text-sm text-rose-600 hidden"></p>
            </div>
        </x-slot>
    </x-action-section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const errorEl = document.querySelector('[data-passkey-error]');
        const nameInput = document.getElementById('new-passkey-name');
        const registerBtn = document.querySelector('[data-passkey-register]');

        function showError(message) {
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
        }

        function messageForError(e) {
            const Errors = window.PasskeyErrors || {};
            if (Errors.NotSupportedError && e instanceof Errors.NotSupportedError) {
                return @json(__('Este navegador o dispositivo no soporta llaves de acceso.'));
            }
            if (Errors.UserCancelledError && e instanceof Errors.UserCancelledError) {
                return @json(__('Cancelaste el registro de la llave.'));
            }
            if (Errors.PasskeyExistsError && e instanceof Errors.PasskeyExistsError) {
                return @json(__('Ya registraste esta llave en esta cuenta.'));
            }
            return @json(__('No se pudo registrar la llave. Intenta de nuevo.'));
        }

        registerBtn?.addEventListener('click', async () => {
            errorEl.classList.add('hidden');
            const name = nameInput.value.trim();

            if (! name) {
                showError(@json(__('Ponle un nombre a la llave antes de continuar.')));
                return;
            }

            registerBtn.disabled = true;

            try {
                await window.Passkeys.register({ name });
                window.location.reload();
            } catch (e) {
                showError(messageForError(e));
                registerBtn.disabled = false;
            }
        });

        document.querySelectorAll('[data-passkey-delete]').forEach((button) => {
            button.addEventListener('click', async () => {
                if (! confirm(@json(__('¿Eliminar esta llave de acceso?')))) {
                    return;
                }

                button.disabled = true;

                const response = await fetch(button.dataset.url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });

                if (response.ok) {
                    window.location.reload();
                } else {
                    button.disabled = false;
                    alert(@json(__('No se pudo eliminar la llave. Intenta de nuevo.')));
                }
            });
        });
    });
</script>
