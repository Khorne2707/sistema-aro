<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Str;
use Laravel\Jetstream\Contracts\CreatesTeams;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class CreateCompany extends Component
{
    #[Validate('required|string|max:255')]
    public string $company_name = '';

    #[Validate('required|string|max:255')]
    public string $owner_name = '';

    #[Validate('required|string|email|max:255')]
    public string $owner_email = '';

    public ?string $generatedPassword = null;

    public ?string $createdCompanyName = null;

    public function createCompany(CreatesTeams $creator): void
    {
        $this->validate([
            'company_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|string|email|max:255|unique:users,email',
        ]);

        $password = Str::password(14);

        $owner = User::create([
            'name' => $this->owner_name,
            'email' => $this->owner_email,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $creator->create($owner, ['name' => $this->company_name]);

        $this->createdCompanyName = $this->company_name;
        $this->generatedPassword = $password;

        $this->reset(['company_name', 'owner_name', 'owner_email']);
    }

    public function dismiss(): void
    {
        $this->reset(['generatedPassword', 'createdCompanyName']);
    }

    public function render()
    {
        return view('livewire.admin.create-company');
    }
}
