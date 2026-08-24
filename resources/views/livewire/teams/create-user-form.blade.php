<div>
    <x-section-border />

    <div class="mt-10 sm:mt-0">
        <x-form-section submit="createUser">
            <x-slot name="title">
                {{ __('Crear Cuenta Nueva') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Crea una cuenta para alguien que todavía no tiene usuario en el sistema. El registro público está desactivado, así que esta es la forma de dar de alta a tu equipo.') }}
            </x-slot>

            <x-slot name="form">
                @if ($generatedPassword)
                    <div class="col-span-6">
                        <div class="rounded-md border border-emerald-200 bg-emerald-50 p-4">
                            <p class="text-sm font-medium text-emerald-800">
                                {{ __('Cuenta creada para :name.', ['name' => $createdUserName]) }}
                            </p>
                            <p class="mt-1 text-sm text-emerald-700">
                                @if ($emailSent)
                                    {{ __('Le mandamos un correo con estos datos y el manual de uso. Aun así, guarda esta contraseña por si acaso — no se volverá a mostrar.') }}
                                @else
                                    {{ __('No se pudo mandar el correo automático todavía (el remitente de prueba solo llega a tu propio correo). Comparte esta contraseña con la persona por un canal seguro (WhatsApp, en persona). No se volverá a mostrar.') }}
                                @endif
                            </p>
                            <div class="mt-3 flex items-center gap-2" x-data>
                                <code x-ref="generatedPassword" class="block flex-1 rounded-md bg-white border border-emerald-200 px-3 py-2 font-mono text-sm text-slate-900">{{ $generatedPassword }}</code>
                                <x-secondary-button type="button" x-on:click="navigator.clipboard.writeText($refs.generatedPassword.textContent.trim())">
                                    {{ __('Copiar') }}
                                </x-secondary-button>
                            </div>
                            <button type="button" wire:click="dismiss" class="mt-3 text-sm text-emerald-700 underline">
                                {{ __('Entendido, crear otra cuenta') }}
                            </button>
                        </div>
                    </div>
                @else
                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="createUserName" value="{{ __('Nombre completo') }}" />
                        <x-input id="createUserName" type="text" class="mt-1 block w-full" wire:model="name" autocomplete="off" />
                        <x-input-error for="name" class="mt-2" />
                    </div>

                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="createUserEmail" value="{{ __('Correo electrónico') }}" />
                        <x-input id="createUserEmail" type="email" class="mt-1 block w-full" wire:model="email" autocomplete="off" />
                        <x-input-error for="email" class="mt-2" />
                    </div>

                    @if ($this->roles->isNotEmpty())
                        <div class="col-span-6 lg:col-span-4">
                            <x-label value="{{ __('Rol') }}" />

                            <div class="relative z-0 mt-1 border border-slate-200 rounded-lg cursor-pointer">
                                @foreach ($this->roles as $index => $roleOption)
                                    <button type="button" class="relative px-4 py-3 inline-flex w-full rounded-lg focus:z-10 focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent {{ $index > 0 ? 'border-t border-slate-200 focus:border-none rounded-t-none' : '' }} {{ ! $loop->last ? 'rounded-b-none' : '' }}"
                                            wire:click="$set('role', '{{ $roleOption->key }}')">
                                        <div class="{{ $role !== $roleOption->key ? 'opacity-50' : '' }}">
                                            <div class="flex items-center">
                                                <div class="text-sm text-slate-600 {{ $role === $roleOption->key ? 'font-semibold' : '' }}">
                                                    {{ $roleOption->name }}
                                                </div>

                                                @if ($role === $roleOption->key)
                                                    <svg class="ms-2 size-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                @endif
                                            </div>

                                            <div class="mt-2 text-xs text-slate-600 text-start">
                                                {{ $roleOption->description }}
                                            </div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </x-slot>

            @unless ($generatedPassword)
                <x-slot name="actions">
                    <x-button>
                        {{ __('Crear cuenta') }}
                    </x-button>
                </x-slot>
            @endunless
        </x-form-section>
    </div>
</div>
