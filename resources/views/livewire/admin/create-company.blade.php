<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex items-start gap-3 bg-white border border-slate-200 rounded-lg p-5">
            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-sky-50">
                <svg class="size-3.5 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16v-4m0-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <p class="text-sm text-slate-600">
                {{ __('Solo tú (administrador de la plataforma) ves esta pantalla. Úsala cuando una empresa nueva te contacte y quiera empezar a usar Sistema ARO — crea su empresa y la cuenta de su dueño en un solo paso.') }}
            </p>
        </div>

        <x-form-section submit="createCompany">
            <x-slot name="title">
                {{ __('Crear Empresa Nueva') }}
            </x-slot>

            <x-slot name="description">
                {{ __('El dueño podrá iniciar sesión de inmediato y suscribirse desde el sistema (14 días de prueba, requiere tarjeta).') }}
            </x-slot>

            <x-slot name="form">
                @if ($generatedPassword)
                    <div class="col-span-6">
                        <div class="rounded-md border border-emerald-200 bg-emerald-50 p-4">
                            <p class="text-sm font-medium text-emerald-800">
                                {{ __('Empresa ":name" creada.', ['name' => $createdCompanyName]) }}
                            </p>
                            <p class="mt-1 text-sm text-emerald-700">
                                @if ($emailSent)
                                    {{ __('Le mandamos un correo al dueño con estos datos y el manual de uso. Aun así, guarda esta contraseña por si acaso — no se volverá a mostrar.') }}
                                @else
                                    {{ __('No se pudo mandar el correo automático todavía (el remitente de prueba solo llega a tu propio correo). Comparte esta contraseña con el dueño por un canal seguro (WhatsApp, en persona). No se volverá a mostrar.') }}
                                @endif
                            </p>
                            <div class="mt-3 flex items-center gap-2" x-data>
                                <code x-ref="generatedPassword" class="block flex-1 rounded-md bg-white border border-emerald-200 px-3 py-2 font-mono text-sm text-slate-900">{{ $generatedPassword }}</code>
                                <x-secondary-button type="button" x-on:click="navigator.clipboard.writeText($refs.generatedPassword.textContent.trim())">
                                    {{ __('Copiar') }}
                                </x-secondary-button>
                            </div>
                            <button type="button" wire:click="dismiss" class="mt-3 text-sm text-emerald-700 underline">
                                {{ __('Entendido, crear otra empresa') }}
                            </button>
                        </div>
                    </div>
                @else
                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="companyName" value="{{ __('Nombre de la empresa') }}" />
                        <x-input id="companyName" type="text" class="mt-1 block w-full" wire:model="company_name" autocomplete="off" />
                        <x-input-error for="company_name" class="mt-2" />
                    </div>

                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="ownerName" value="{{ __('Nombre del dueño') }}" />
                        <x-input id="ownerName" type="text" class="mt-1 block w-full" wire:model="owner_name" autocomplete="off" />
                        <x-input-error for="owner_name" class="mt-2" />
                    </div>

                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="ownerEmail" value="{{ __('Correo del dueño') }}" />
                        <x-input id="ownerEmail" type="email" class="mt-1 block w-full" wire:model="owner_email" autocomplete="off" />
                        <x-input-error for="owner_email" class="mt-2" />
                    </div>
                @endif
            </x-slot>

            @unless ($generatedPassword)
                <x-slot name="actions">
                    <x-button>
                        {{ __('Crear empresa') }}
                    </x-button>
                </x-slot>
            @endunless
        </x-form-section>
    </div>
</div>
