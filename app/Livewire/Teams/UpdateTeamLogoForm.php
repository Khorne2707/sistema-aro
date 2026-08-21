<?php

namespace App\Livewire\Teams;

use App\Models\Team;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateTeamLogoForm extends Component
{
    use WithFileUploads;

    public Team $team;

    #[Validate('nullable|mimes:jpg,jpeg,png|max:1024')]
    public $logo = null;

    public function mount(Team $team): void
    {
        $this->team = $team;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->logo) {
            $this->team->updateLogo($this->logo);
        }

        $this->reset('logo');
        $this->dispatch('saved');
    }

    public function removeLogo(): void
    {
        $this->team->deleteLogo();
    }

    public function render()
    {
        return view('livewire.teams.update-team-logo-form');
    }
}
