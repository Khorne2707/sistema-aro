<?php

namespace App\Livewire\Crm;

use App\Services\ReportsService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Reports extends Component
{
    public function mount(): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);
    }

    public function render(ReportsService $reports)
    {
        return view('livewire.crm.reports', $reports->summary());
    }
}
