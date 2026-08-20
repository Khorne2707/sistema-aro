<x-action-section>
    <x-slot name="title">
        {{ __('Eliminar Empresa') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Elimina esta empresa de forma permanente.') }}
    </x-slot>

    <x-slot name="content">
        <div class="max-w-xl text-sm text-slate-600">
            {{ __('Una vez que una empresa es eliminada, todos sus recursos y datos se eliminarán de forma permanente. Antes de eliminar esta empresa, descarga cualquier dato o información relacionada con ella que desees conservar.') }}
        </div>

        <div class="mt-5">
            <x-danger-button wire:click="$toggle('confirmingTeamDeletion')" wire:loading.attr="disabled">
                {{ __('Eliminar Empresa') }}
            </x-danger-button>
        </div>

        <!-- Delete Team Confirmation Modal -->
        <x-confirmation-modal wire:model.live="confirmingTeamDeletion">
            <x-slot name="title">
                {{ __('Eliminar Empresa') }}
            </x-slot>

            <x-slot name="content">
                {{ __('¿Estás seguro de que deseas eliminar esta empresa? Una vez eliminada, todos sus recursos y datos se eliminarán de forma permanente.') }}
            </x-slot>

            <x-slot name="footer">
                <x-secondary-button wire:click="$toggle('confirmingTeamDeletion')" wire:loading.attr="disabled">
                    {{ __('Cancelar') }}
                </x-secondary-button>

                <x-danger-button class="ms-3" wire:click="deleteTeam" wire:loading.attr="disabled">
                    {{ __('Eliminar Empresa') }}
                </x-danger-button>
            </x-slot>
        </x-confirmation-modal>
    </x-slot>
</x-action-section>
