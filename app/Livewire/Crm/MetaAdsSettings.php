<?php

namespace App\Livewire\Crm;

use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class MetaAdsSettings extends Component
{
    public function mount(): void
    {
        Gate::authorize('update', Auth::user()->currentTeam);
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
    }

    public function render()
    {
        return view('livewire.crm.meta-ads-settings', [
            'team' => Auth::user()->currentTeam,
            'metaAppConfigured' => filled(PlatformSetting::get('meta_app_id')) && filled(PlatformSetting::get('meta_app_secret')),
            'webhookUrl' => route('meta-leads.webhook'),
            'verifyToken' => config('services.meta.verify_token'),
        ]);
    }
}
