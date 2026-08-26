<?php

namespace App\Livewire\Crm;

use App\Models\Company;
use App\Models\Contact;
use App\Services\MessageAutomationService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Contacts extends Component
{
    use WithPagination;

    public bool $showForm = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('nullable|email|max:255')]
    public string $email = '';

    #[Validate('nullable|string|max:50')]
    public string $phone = '';

    #[Validate('nullable|string|max:255')]
    public string $source = '';

    #[Validate('nullable|exists:companies,id')]
    public ?int $company_id = null;

    public function create(): void
    {
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        auth()->user()->currentTeam->contacts()->create([
            'name' => $this->name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'source' => $this->source ?: null,
            'company_id' => $this->company_id ?: null,
            'owner_id' => auth()->id(),
        ]);

        $this->reset(['name', 'email', 'phone', 'source', 'company_id', 'showForm']);
    }

    public function delete(Contact $contact): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);

        $contact->delete();
    }

    public function updateFollowUpStatus(Contact $contact, string $status, MessageAutomationService $automation): void
    {
        if (! in_array($status, ['nuevo_prospecto', 'sin_contestar', 'en_proceso_venta'], true)) {
            return;
        }

        $contact->update(['follow_up_status' => $status]);
        $automation->maybeSendForStatusChange($contact);
    }

    public function render()
    {
        return view('livewire.crm.contacts', [
            'contacts' => Contact::query()->with('company')->latest()->paginate(15),
            'companies' => Company::query()->orderBy('name')->get(),
        ]);
    }
}
