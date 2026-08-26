<?php

namespace App\Livewire\Crm;

use App\Jobs\ExecuteDigitalEmployeeTask;
use App\Models\Campaign;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class Campaigns extends Component
{
    public bool $showForm = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|in:whatsapp,meta,google,otro')]
    public string $channel = 'meta';

    #[Validate('nullable|string|max:255')]
    public string $objective = '';

    #[Validate('nullable|numeric|min:0')]
    public string $budget = '';

    #[Validate('nullable|date')]
    public string $starts_at = '';

    #[Validate('nullable|date')]
    public string $ends_at = '';

    #[Validate('nullable|string')]
    public string $content = '';

    public string $brief = '';

    public bool $drafting = false;

    public ?string $draftError = null;

    public function create(): void
    {
        $this->showForm = true;
    }

    public function draftWithAi(): void
    {
        $this->drafting = true;
        $this->draftError = null;

        $employee = auth()->user()->currentTeam->digitalEmployees()
            ->where('task_type', 'draft_campaign_copy')
            ->where('is_active', true)
            ->first();

        if (! $employee) {
            $this->draftError = 'No hay un Empleado Digital configurado para esta tarea.';
            $this->drafting = false;

            return;
        }

        $task = $employee->tasks()->create([
            'team_id' => auth()->user()->currentTeam->id,
            'triggered_by_user_id' => auth()->id(),
            'input_data' => [
                'brief' => $this->brief,
                'channel' => $this->channel,
                'objective' => $this->objective,
            ],
        ]);

        ExecuteDigitalEmployeeTask::dispatchSync($task);

        $task->refresh();

        if ($task->status === 'completed') {
            $this->content = trim($task->execution->response_received);
        } else {
            $this->draftError = $task->execution->error_message ?? 'No se pudo generar el borrador.';
        }

        $this->drafting = false;
    }

    public function save(): void
    {
        $this->validate();

        auth()->user()->currentTeam->campaigns()->create([
            'name' => $this->name,
            'channel' => $this->channel,
            'objective' => $this->objective ?: null,
            'budget' => $this->budget ?: null,
            'starts_at' => $this->starts_at ?: null,
            'ends_at' => $this->ends_at ?: null,
            'content' => $this->content ?: null,
        ]);

        $this->reset(['name', 'objective', 'budget', 'starts_at', 'ends_at', 'content', 'brief', 'showForm']);
        $this->channel = 'meta';
    }

    public function updateStatus(Campaign $campaign, string $status): void
    {
        if (! in_array($status, ['planeada', 'activa', 'pausada', 'finalizada'], true)) {
            return;
        }

        $campaign->update(['status' => $status]);
    }

    public function delete(Campaign $campaign): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);

        $campaign->delete();
    }

    public function render()
    {
        return view('livewire.crm.campaigns', [
            'campaigns' => Campaign::query()->latest()->get(),
        ]);
    }
}
