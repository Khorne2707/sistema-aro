<x-form-section submit="save">
    <x-slot name="title">
        {{ __('Logo de la Empresa') }}
    </x-slot>

    <x-slot name="description">
        {{ __('El logo se muestra en el selector de empresa en la parte superior del sistema.') }}
    </x-slot>

    <x-slot name="form">
        <div x-data="{logoPreview: null}" class="col-span-6 sm:col-span-4">
            <input type="file" id="logo" class="hidden"
                        wire:model="logo"
                        x-ref="logo"
                        x-on:change="
                                const reader = new FileReader();
                                reader.onload = (e) => { logoPreview = e.target.result; };
                                reader.readAsDataURL($refs.logo.files[0]);
                        " />

            <x-label for="logo" value="{{ __('Logo') }}" />

            <div class="mt-2" x-show="! logoPreview">
                @if ($team->logo_url)
                    <img src="{{ $team->logo_url }}" alt="{{ $team->name }}" class="rounded-md size-20 object-cover">
                @else
                    <span class="flex size-20 items-center justify-center rounded-md bg-accent font-mono text-lg font-semibold text-white">
                        {{ Str::of($team->name)->explode(' ')->map(fn ($p) => Str::substr($p, 0, 1))->take(2)->implode('') }}
                    </span>
                @endif
            </div>

            <div class="mt-2" x-show="logoPreview" style="display: none;">
                <span class="block rounded-md size-20 bg-cover bg-no-repeat bg-center"
                      x-bind:style="'background-image: url(\'' + logoPreview + '\');'">
                </span>
            </div>

            <x-secondary-button class="mt-2 me-2" type="button" x-on:click.prevent="$refs.logo.click()">
                {{ __('Seleccionar Logo') }}
            </x-secondary-button>

            @if ($team->logo_url)
                <x-secondary-button type="button" class="mt-2" wire:click="removeLogo">
                    {{ __('Quitar Logo') }}
                </x-secondary-button>
            @endif

            <x-input-error for="logo" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="me-3" on="saved">
            {{ __('Guardado.') }}
        </x-action-message>

        <x-button wire:loading.attr="disabled" wire:target="logo">
            {{ __('Guardar') }}
        </x-button>
    </x-slot>
</x-form-section>
