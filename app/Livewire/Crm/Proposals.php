<?php

namespace App\Livewire\Crm;

use App\Models\Proposal;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Proposals extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.crm.proposals', [
            'proposals' => Proposal::query()->with('contact')->latest()->paginate(15),
        ]);
    }
}
