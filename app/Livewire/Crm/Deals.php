<?php

namespace App\Livewire\Crm;

use App\Models\Deal;
use App\Models\Pipeline;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Deals extends Component
{
    public function moveStage(Deal $deal, int $stageId): void
    {
        $deal->update(['pipeline_stage_id' => $stageId]);
    }

    public function render()
    {
        $pipeline = Pipeline::query()->with('stages.deals.contact')->first();

        return view('livewire.crm.deals', [
            'pipeline' => $pipeline,
        ]);
    }
}
