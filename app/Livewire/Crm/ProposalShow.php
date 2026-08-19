<?php

namespace App\Livewire\Crm;

use App\Models\Proposal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class ProposalShow extends Component
{
    public Proposal $proposal;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('nullable|string')]
    public string $content = '';

    public function mount(Proposal $proposal): void
    {
        $this->proposal = $proposal;
        $this->title = $proposal->title;
        $this->content = $proposal->content ?? '';
    }

    public function save(): void
    {
        $this->validate();

        $this->proposal->update([
            'title' => $this->title,
            'content' => $this->content,
        ]);

        $this->dispatch('saved');
    }

    public function updateStatus(string $status): void
    {
        $this->proposal->update([
            'status' => $status,
            'sent_at' => $status === 'sent' ? now() : $this->proposal->sent_at,
        ]);
    }

    public function render()
    {
        return view('livewire.crm.proposal-show');
    }
}
