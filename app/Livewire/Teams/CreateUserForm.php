<?php

namespace App\Livewire\Teams;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Laravel\Jetstream\Jetstream;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateUserForm extends Component
{
    public Team $team;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|email|max:255')]
    public string $email = '';

    public ?string $role = null;

    public ?string $generatedPassword = null;

    public ?string $createdUserName = null;

    public function mount(Team $team): void
    {
        $this->team = $team;
        $this->role = Jetstream::$roles[0]->key ?? null;
    }

    public function getRolesProperty()
    {
        return collect(Jetstream::$roles)->values();
    }

    public function createUser(): void
    {
        Gate::authorize('addTeamMember', $this->team);

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
        ]);

        $password = Str::password(14);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $this->team->users()->attach($user, ['role' => $this->role]);

        $this->createdUserName = $user->name;
        $this->generatedPassword = $password;

        $this->reset(['name', 'email']);
        $this->role = Jetstream::$roles[0]->key ?? null;
    }

    public function dismiss(): void
    {
        $this->reset(['generatedPassword', 'createdUserName']);
    }

    public function render()
    {
        return view('livewire.teams.create-user-form');
    }
}
