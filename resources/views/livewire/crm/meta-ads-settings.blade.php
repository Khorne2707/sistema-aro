<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="flex items-start gap-3 bg-white border border-slate-200 rounded-lg p-5">
            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-sky-50">
                <svg class="size-3.5 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16v-4m0-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <p class="text-sm text-slate-600">
                {{ __('Conecta tu Página de Facebook para que los leads de tus formularios de Meta Ads (Facebook/Instagram) entren automáticamente como contactos al Pipeline, sin que nadie los tenga que copiar a mano.') }}
            </p>
        </div>

        <x-form-section submit="save">
            <x-slot name="title">
                {{ __('Datos de tu Página de Facebook') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Los obtienes desde tu App de Meta for Developers, una vez que la hayas creado y hayas vinculado tu Página.') }}
            </x-slot>

            <x-slot name="form">
                @if ($saved)
                    <div class="col-span-6">
                        <div class="rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                            {{ __('Datos guardados.') }}
                        </div>
                    </div>
                @endif

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="metaPageId" value="{{ __('ID de la Página de Facebook') }}" />
                    <x-input id="metaPageId" type="text" class="mt-1 block w-full" wire:model="meta_page_id" autocomplete="off" />
                    <x-input-error for="meta_page_id" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="metaPageName" value="{{ __('Nombre de la Página (solo para identificarla aquí)') }}" />
                    <x-input id="metaPageName" type="text" class="mt-1 block w-full" wire:model="meta_page_name" autocomplete="off" />
                    <x-input-error for="meta_page_name" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="metaPageAccessToken" value="{{ __('Token de Acceso de la Página (Page Access Token)') }}" />
                    <x-input id="metaPageAccessToken" type="password" class="mt-1 block w-full" wire:model="meta_page_access_token" autocomplete="off" />
                    <p class="mt-1 text-xs text-slate-500">{{ __('Se guarda cifrado. Si ya hay uno guardado, se muestra como puntos — solo escribe uno nuevo si lo quieres reemplazar.') }}</p>
                    <x-input-error for="meta_page_access_token" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button>
                    {{ __('Guardar') }}
                </x-button>

                @if ($meta_page_id)
                    <button type="button" wire:click="disconnect" wire:confirm="{{ __('¿Desconectar esta Página de Facebook?') }}" class="ms-3 text-sm text-red-600 underline">
                        {{ __('Desconectar') }}
                    </button>
                @endif
            </x-slot>
        </x-form-section>

        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <h3 class="text-sm font-semibold text-slate-800">{{ __('Cómo conectar tu Página (una sola vez)') }}</h3>

            <ol class="mt-3 space-y-2 text-sm text-slate-600 list-decimal list-inside">
                <li>{{ __('Crea una App en developers.facebook.com (tipo "Negocios") y agrégale el producto "Webhooks".') }}</li>
                <li>{{ __('En la configuración del Webhook, usa estos datos:') }}</li>
            </ol>

            <div class="mt-3 space-y-3" x-data>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">{{ __('URL de retorno (Callback URL)') }}</p>
                    <div class="mt-1 flex items-center gap-2">
                        <code x-ref="webhookUrl" class="block flex-1 rounded-md bg-slate-50 border border-slate-200 px-3 py-2 font-mono text-xs text-slate-900 break-all">{{ $webhookUrl }}</code>
                        <x-secondary-button type="button" x-on:click="navigator.clipboard.writeText($refs.webhookUrl.textContent.trim())">
                            {{ __('Copiar') }}
                        </x-secondary-button>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">{{ __('Token de verificación (Verify Token)') }}</p>
                    <div class="mt-1 flex items-center gap-2">
                        <code x-ref="verifyToken" class="block flex-1 rounded-md bg-slate-50 border border-slate-200 px-3 py-2 font-mono text-xs text-slate-900 break-all">{{ $verifyToken ?: __('(falta configurar META_WEBHOOK_VERIFY_TOKEN)') }}</code>
                        @if ($verifyToken)
                            <x-secondary-button type="button" x-on:click="navigator.clipboard.writeText($refs.verifyToken.textContent.trim())">
                                {{ __('Copiar') }}
                            </x-secondary-button>
                        @endif
                    </div>
                </div>
            </div>

            <ol start="3" class="mt-3 space-y-2 text-sm text-slate-600 list-decimal list-inside">
                <li>{{ __('Suscribe el campo "leadgen" del webhook a tu Página.') }}</li>
                <li>{{ __('Genera un Token de Acceso de la Página (Page Access Token) con permiso "leads_retrieval" y pégalo arriba, junto con el ID de la Página.') }}</li>
                <li>{{ __('Mientras la App esté en modo desarrollo, agrégate a ti mismo como Administrador/Tester de la App para poder probar con leads reales de tu Página — no hace falta esperar la revisión de Meta para tu propio negocio.') }}</li>
            </ol>
        </div>
    </div>
</div>
