<?php

namespace App\Livewire\Admin;

use App\Models\PlatformSetting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class PlatformSettings extends Component
{
    #[Validate('nullable|string|max:255')]
    public string $meta_app_id = '';

    #[Validate('nullable|string')]
    public string $meta_app_secret = '';

    public bool $saved = false;

    public function mount(): void
    {
        $this->meta_app_id = (string) PlatformSetting::get('meta_app_id');
        $this->meta_app_secret = PlatformSetting::get('meta_app_secret') ? str_repeat('•', 20) : '';
    }

    public function save(): void
    {
        $this->validate([
            'meta_app_id' => 'nullable|string|max:255',
            'meta_app_secret' => 'nullable|string',
        ]);

        PlatformSetting::set('meta_app_id', $this->meta_app_id ?: null);

        if ($this->meta_app_secret !== '' && ! str_starts_with($this->meta_app_secret, '•')) {
            PlatformSetting::set('meta_app_secret', $this->meta_app_secret);
        }

        $this->meta_app_secret = PlatformSetting::get('meta_app_secret') ? str_repeat('•', 20) : '';
        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.admin.platform-settings');
    }
}
