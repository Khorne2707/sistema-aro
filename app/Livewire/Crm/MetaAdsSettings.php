<?php

namespace App\Livewire\Crm;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class MetaAdsSettings extends Component
{
    #[Validate('nullable|string|max:255')]
    public string $meta_page_id = '';

    #[Validate('nullable|string|max:255')]
    public string $meta_page_name = '';

    #[Validate('nullable|string')]
    public string $meta_page_access_token = '';

    public bool $saved = false;

    public function mount(): void
    {
        $team = Auth::user()->currentTeam;

        Gate::authorize('update', $team);

        $this->meta_page_id = (string) $team->meta_page_id;
        $this->meta_page_name = (string) $team->meta_page_name;
        $this->meta_page_access_token = $team->meta_page_access_token ? str_repeat('•', 20) : '';
    }

    public function save(): void
    {
        $team = Auth::user()->currentTeam;

        Gate::authorize('update', $team);

        $this->validate([
            'meta_page_id' => 'nullable|string|max:255',
            'meta_page_name' => 'nullable|string|max:255',
            'meta_page_access_token' => 'nullable|string',
        ]);

        $data = [
            'meta_page_id' => $this->meta_page_id ?: null,
            'meta_page_name' => $this->meta_page_name ?: null,
        ];

        if ($this->meta_page_access_token !== '' && ! str_starts_with($this->meta_page_access_token, '•')) {
            $data['meta_page_access_token'] = $this->meta_page_access_token;
        }

        $team->update($data);

        $this->meta_page_access_token = $team->fresh()->meta_page_access_token ? str_repeat('•', 20) : '';
        $this->saved = true;
    }

    public function disconnect(): void
    {
        $team = Auth::user()->currentTeam;

        Gate::authorize('update', $team);

        $team->update([
            'meta_page_id' => null,
            'meta_page_name' => null,
            'meta_page_access_token' => null,
        ]);

        $this->meta_page_id = '';
        $this->meta_page_name = '';
        $this->meta_page_access_token = '';
        $this->saved = false;
    }

    public function render()
    {
        return view('livewire.crm.meta-ads-settings', [
            'webhookUrl' => route('meta-leads.webhook'),
            'verifyToken' => config('services.meta.verify_token'),
        ]);
    }
}
