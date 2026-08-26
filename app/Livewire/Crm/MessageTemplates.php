<?php

namespace App\Livewire\Crm;

use App\Jobs\ExecuteDigitalEmployeeTask;
use App\Models\MessageTemplate;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class MessageTemplates extends Component
{
    public bool $showForm = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|in:contact_created,follow_up_status')]
    public string $trigger = 'contact_created';

    #[Validate('required_if:trigger,follow_up_status|in:nuevo_prospecto,sin_contestar,en_proceso_venta')]
    public string $target_status = 'sin_contestar';

    #[Validate('nullable|integer|min:1|max:90')]
    public string $frequency_days = '';

    #[Validate('required|string')]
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
            ->where('task_type', 'draft_message_template')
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
            'input_data' => ['brief' => $this->brief],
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
        Gate::authorize('manage', auth()->user()->currentTeam);

        $this->validate();

        auth()->user()->currentTeam->messageTemplates()->create([
            'name' => $this->name,
            'trigger' => $this->trigger,
            'target_status' => $this->trigger === 'follow_up_status' ? $this->target_status : null,
            'frequency_days' => $this->trigger === 'follow_up_status' && $this->frequency_days !== '' ? (int) $this->frequency_days : null,
            'channel' => 'text',
            'content' => $this->content,
        ]);

        $this->reset(['name', 'content', 'brief', 'showForm', 'frequency_days']);
        $this->trigger = 'contact_created';
        $this->target_status = 'sin_contestar';
    }

    public function toggleActive(MessageTemplate $messageTemplate): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);

        $messageTemplate->update(['is_active' => ! $messageTemplate->is_active]);
    }

    public function delete(MessageTemplate $messageTemplate): void
    {
        Gate::authorize('manage', auth()->user()->currentTeam);

        $messageTemplate->delete();
    }

    public function render()
    {
        return view('livewire.crm.message-templates', [
            'templates' => MessageTemplate::query()->latest()->get(),
        ]);
    }
}
