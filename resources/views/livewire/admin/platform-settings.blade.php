<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex items-start gap-3 bg-white border border-slate-200 rounded-lg p-5">
            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-sky-50">
                <svg class="size-3.5 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16v-4m0-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <p class="text-sm text-slate-600">
                {{ __('Solo tú (administrador de la plataforma) ves esta pantalla. Aquí se configuran credenciales que aplican a todo Sistema ARO, no a una sola empresa.') }}
            </p>
        </div>

        <x-form-section submit="save">
            <x-slot name="title">
                {{ __('App de Meta for Developers') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Se usa para que cualquier empresa pueda conectar su Página de Facebook desde "Meta Ads" con el botón "Conectar con Facebook". La App se crea una sola vez en developers.facebook.com.') }}
            </x-slot>

            <x-slot name="form">
                @if ($saved)
                    <div class="col-span-6">
                        <div class="rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                            {{ __('Datos guardados. Ya puedes usar "Conectar con Facebook" en Meta Ads.') }}
                        </div>
                    </div>
                @endif

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="metaAppId" value="{{ __('App ID') }}" />
                    <x-input id="metaAppId" type="text" class="mt-1 block w-full" wire:model="meta_app_id" autocomplete="off" />
                    <x-input-error for="meta_app_id" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="metaAppSecret" value="{{ __('App Secret') }}" />
                    <x-input id="metaAppSecret" type="password" class="mt-1 block w-full" wire:model="meta_app_secret" autocomplete="off" />
                    <p class="mt-1 text-xs text-slate-500">{{ __('Se guarda cifrado. Si ya hay uno guardado, se muestra como puntos — solo escribe uno nuevo si lo quieres reemplazar.') }}</p>
                    <x-input-error for="meta_app_secret" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button>
                    {{ __('Guardar') }}
                </x-button>
            </x-slot>
        </x-form-section>
    </div>
</div>
