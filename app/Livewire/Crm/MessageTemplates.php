<?php

namespace App\Livewire\Crm;

use App\Models\MessageTemplate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class MessageTemplates extends Component
{
    public bool $showForm = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    public string $trigger = 'contact_created';

    #[Validate('required|string')]
    public string $content = '';

    public function create(): void
    {
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        auth()->user()->currentTeam->messageTemplates()->create([
            'name' => $this->name,
            'trigger' => $this->trigger,
            'channel' => 'text',
            'content' => $this->content,
        ]);

        $this->reset(['name', 'content', 'showForm']);
        $this->trigger = 'contact_created';
    }

    public function toggleActive(MessageTemplate $messageTemplate): void
    {
        $messageTemplate->update(['is_active' => ! $messageTemplate->is_active]);
    }

    public function delete(MessageTemplate $messageTemplate): void
    {
        $messageTemplate->delete();
    }

    public function render()
    {
        return view('livewire.crm.message-templates', [
            'templates' => MessageTemplate::query()->latest()->get(),
        ]);
    }
}
