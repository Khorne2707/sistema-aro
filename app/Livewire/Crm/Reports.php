<?php

namespace App\Livewire\Crm;

use App\Models\Activity;
use App\Models\Deal;
use App\Models\DigitalEmployeeTask;
use App\Models\Proposal;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Reports extends Component
{
    public function render()
    {
        $dealsWon = Deal::where('status', 'won')->count();
        $dealsLost = Deal::where('status', 'lost')->count();
        $dealsClosed = $dealsWon + $dealsLost;

        $activitiesPending = Activity::whereNull('completed_at')->count();
        $activitiesOverdue = Activity::whereNull('completed_at')->where('due_at', '<', now())->count();

        $proposalsByStatus = Proposal::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $proposalsDecided = ($proposalsByStatus['accepted'] ?? 0) + ($proposalsByStatus['rejected'] ?? 0);

        $tasksByStatus = DigitalEmployeeTask::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('livewire.crm.reports', [
            'dealsOpen' => Deal::where('status', 'open')->count(),
            'pipelineValue' => Deal::where('status', 'open')->sum('value'),
            'dealsWon' => $dealsWon,
            'dealsLost' => $dealsLost,
            'winRate' => $dealsClosed > 0 ? round(($dealsWon / $dealsClosed) * 100) : null,

            'activitiesPending' => $activitiesPending,
            'activitiesOverdue' => $activitiesOverdue,
            'activitiesCompleted7d' => Activity::whereNotNull('completed_at')->where('completed_at', '>=', now()->subDays(7))->count(),

            'proposalsByStatus' => $proposalsByStatus,
            'proposalsTotal' => $proposalsByStatus->sum(),
            'proposalAcceptanceRate' => $proposalsDecided > 0 ? round((($proposalsByStatus['accepted'] ?? 0) / $proposalsDecided) * 100) : null,

            'tasksByStatus' => $tasksByStatus,
            'tasksTotal' => $tasksByStatus->sum(),
        ]);
    }
}
