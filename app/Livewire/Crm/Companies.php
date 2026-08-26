<?php

namespace App\Livewire\Crm;

use App\Models\Company;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Companies extends Component
{
    use WithPagination;

    public bool $showForm = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('nullable|string|max:20')]
    public string $rfc = '';

    #[Validate('nullable|string|max:255')]
    public string $industry = '';

    #[Validate('nullable|string')]
    public string $notes = '';

    public function create(): void
    {
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        auth()->user()->currentTeam->companies()->create([
            'name' => $this->name,
            'rfc' => $this->rfc ?: null,
            'industry' => $this->industry ?: null,
            'notes' => $this->notes ?: null,
        ]);

        $this->reset(['name', 'rfc', 'industry', 'notes', 'showForm']);
    }

    public function delete(Company $company): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);

        $company->delete();
    }

    public function render()
    {
        return view('livewire.crm.companies', [
            'companies' => Company::query()->latest()->paginate(15),
        ]);
    }
}
