<?php

namespace App\Livewire\Teams;

use App\Mail\WelcomeNewAccount;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Jetstream\Jetstream;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Throwable;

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

    public bool $emailSent = false;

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
        $this->emailSent = $this->sendWelcomeEmail($user, $password);

        $this->reset(['name', 'email']);
        $this->role = Jetstream::$roles[0]->key ?? null;
    }

    protected function sendWelcomeEmail(User $user, string $password): bool
    {
        try {
            Mail::to($user)->send(new WelcomeNewAccount($user, $password));

            return true;
        } catch (Throwable $e) {
            Log::warning('No se pudo enviar el correo de bienvenida.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function dismiss(): void
    {
        $this->reset(['generatedPassword', 'createdUserName', 'emailSent']);
    }

    public function render()
    {
        return view('livewire.teams.create-user-form');
    }
}
