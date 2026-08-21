<?php

namespace App\Livewire\Crm;

use App\Services\ChatwootService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Inbox extends Component
{
    public bool $provisioning = false;

    public function activate(ChatwootService $chatwoot): void
    {
        $this->provisioning = true;

        $team = auth()->user()->currentTeam;

        $chatwoot->provisionForTeam($team, auth()->user());

        $this->provisioning = false;
    }

    public function open(ChatwootService $chatwoot): void
    {
        $team = auth()->user()->currentTeam;

        $team->inboxConversations()->where('needs_reply', true)->update(['needs_reply' => false]);

        $url = $chatwoot->generateSsoLink($team->chatwoot_agent_user_id);

        $this->redirect($url, navigate: false);
    }

    public function render()
    {
        return view('livewire.crm.inbox', [
            'team' => auth()->user()->currentTeam,
            'conversations' => auth()->user()->currentTeam->inboxConversations()->latest('last_message_at')->limit(20)->get(),
        ]);
    }
}
