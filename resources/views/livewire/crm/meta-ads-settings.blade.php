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

        @if (! $metaAppConfigured)
            <div class="flex items-start gap-3 bg-amber-50 border border-amber-200 rounded-lg p-5">
                <p class="text-sm text-amber-800">
                    {{ __('Esta función todavía no está activa: falta cargar el App ID y App Secret de Meta en Configuración de la Plataforma (Admin) — se obtienen al crear la App en developers.facebook.com.') }}
                </p>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-lg p-6">
            @if ($team->meta_page_id)
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-900">
                            {{ __('Página conectada: :name', ['name' => $team->meta_page_name ?? $team->meta_page_id]) }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">ID: {{ $team->meta_page_id }}</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                        {{ __('Activa') }}
                    </span>
                </div>

                <button type="button" wire:click="disconnect" wire:confirm="{{ __('¿Desconectar esta Página de Facebook? Dejarás de recibir leads de Meta Ads automáticamente.') }}" class="mt-4 text-sm text-red-600 underline">
                    {{ __('Desconectar') }}
                </button>
            @else
                <p class="text-sm text-slate-600">
                    {{ __('Todavía no has conectado ninguna Página de Facebook.') }}
                </p>

                <a href="{{ $metaAppConfigured ? route('crm.meta-oauth.redirect') : '#' }}"
                   @class([
                       'mt-4 inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium text-white transition',
                       'bg-[#1877F2] hover:bg-[#1465cf]' => $metaAppConfigured,
                       'bg-slate-300 cursor-not-allowed pointer-events-none' => ! $metaAppConfigured,
                   ])>
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.15 8.44 9.94v-7.03H7.9v-2.9h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.9h-2.34V22c4.78-.8 8.44-4.94 8.44-9.94z"/></svg>
                    {{ __('Conectar con Facebook') }}
                </a>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <h3 class="text-sm font-semibold text-slate-800">{{ __('Configuración inicial de la App de Meta (una sola vez, la haces tú)') }}</h3>

            <ol class="mt-3 space-y-2 text-sm text-slate-600 list-decimal list-inside">
                <li>{{ __('Crea una App en developers.facebook.com (tipo "Negocios") y agrégale los productos "Facebook Login" y "Webhooks".') }}</li>
                <li>{{ __('En Webhooks, usa estos datos:') }}</li>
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
                <li>{{ __('Suscribe el campo "leadgen" del webhook a nivel App.') }}</li>
                <li>{{ __('En Facebook Login → Configuración, agrega esta URL de redirección OAuth válida:') }}</li>
            </ol>

            <div class="mt-2" x-data>
                <div class="flex items-center gap-2">
                    <code x-ref="oauthUrl" class="block flex-1 rounded-md bg-slate-50 border border-slate-200 px-3 py-2 font-mono text-xs text-slate-900 break-all">{{ route('crm.meta-oauth.callback') }}</code>
                    <x-secondary-button type="button" x-on:click="navigator.clipboard.writeText($refs.oauthUrl.textContent.trim())">
                        {{ __('Copiar') }}
                    </x-secondary-button>
                </div>
            </div>

            <ol start="5" class="mt-3 space-y-2 text-sm text-slate-600 list-decimal list-inside">
                <li>{{ __('Mientras la App esté en modo desarrollo, solo pueden conectar su Página las cuentas de Facebook que agregues como Admin/Desarrollador/Tester en Roles de la App — así puedes probar con la Página real de una empresa antes de pedirle revisión a Meta.') }}</li>
                <li>{{ __('Copia el App ID y el App Secret y pégalos en Configuración de la Plataforma (Admin), en el menú de tu cuenta.') }}</li>
            </ol>
        </div>
    </div>
</div>
