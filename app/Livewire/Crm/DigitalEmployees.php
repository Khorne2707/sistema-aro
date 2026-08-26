<?php

namespace App\Livewire\Crm;

use App\Models\DigitalEmployee;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class DigitalEmployees extends Component
{
    public const TASK_LABELS = [
        'draft_message_template' => 'Redacta plantillas de mensajes automáticos',
        'draft_proposal' => 'Redacta propuestas comerciales',
        'draft_campaign_copy' => 'Redacta copy de campañas',
        'auto_reply_chat' => 'Responde mensajes automáticamente (chatbot)',
    ];

    public ?int $editingId = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('nullable|string|max:255')]
    public string $role_description = '';

    #[Validate('required|string|min:20|max:4000')]
    public string $system_prompt = '';

    public function edit(DigitalEmployee $digitalEmployee): void
    {
        $this->editingId = $digitalEmployee->id;
        $this->name = $digitalEmployee->name;
        $this->role_description = $digitalEmployee->role_description ?? '';
        $this->system_prompt = $digitalEmployee->system_prompt;
    }

    public function cancelEdit(): void
    {
        $this->reset(['editingId', 'name', 'role_description', 'system_prompt']);
        $this->resetValidation();
    }

    public function save(): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);

        $this->validate();

        $employee = DigitalEmployee::findOrFail($this->editingId);

        $employee->update([
            'name' => $this->name,
            'role_description' => $this->role_description ?: null,
            'system_prompt' => $this->system_prompt,
        ]);

        $this->cancelEdit();
        $this->dispatch('saved');
    }

    public function toggleActive(DigitalEmployee $digitalEmployee): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);

        $digitalEmployee->update(['is_active' => ! $digitalEmployee->is_active]);
    }

    public function render()
    {
        return view('livewire.crm.digital-employees', [
            'employees' => auth()->user()->currentTeam->digitalEmployees()
                ->whereIn('task_type', array_keys(self::TASK_LABELS))
                ->with(['tasks' => fn ($query) => $query->latest()->limit(3)->with('execution')])
                ->orderBy('name')
                ->get(),
        ]);
    }
}
