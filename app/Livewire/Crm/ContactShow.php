<?php

namespace App\Livewire\Crm;

use App\Jobs\ExecuteDigitalEmployeeTask;
use App\Models\Activity;
use App\Models\Contact;
use App\Models\PipelineStage;
use App\Models\Proposal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class ContactShow extends Component
{
    public Contact $contact;

    public bool $showActivityForm = false;
    public bool $showDealForm = false;
    public bool $showProposalForm = false;
    public bool $suggesting = false;
    public bool $draftingProposal = false;
    public ?string $suggestedMessage = null;
    public ?string $suggestionError = null;
    public ?string $proposalError = null;

    #[Validate('required_if:showProposalForm,true|string|max:255')]
    public string $proposal_title = '';

    #[Validate('nullable|string')]
    public string $proposal_brief = '';

    #[Validate('required|in:llamada,email,whatsapp,nota')]
    public string $type = 'nota';

    #[Validate('nullable|string')]
    public string $notes = '';

    #[Validate('nullable|date')]
    public string $due_at = '';

    #[Validate('required_if:showDealForm,true|string|max:255')]
    public string $deal_title = '';

    #[Validate('nullable|numeric|min:0')]
    public string $deal_value = '';

    public function mount(Contact $contact): void
    {
        $this->contact = $contact;
    }

    public function updateFollowUpStatus(string $status): void
    {
        if (! in_array($status, ['nuevo_prospecto', 'sin_contestar', 'en_proceso_venta'], true)) {
            return;
        }

        $this->contact->update(['follow_up_status' => $status]);
    }

    public function createDeal(): void
    {
        $this->validate([
            'deal_title' => 'required|string|max:255',
            'deal_value' => 'nullable|numeric|min:0',
        ]);

        $firstStage = PipelineStage::whereHas('pipeline', fn ($q) => $q->where('team_id', $this->contact->team_id))
            ->orderBy('order')
            ->first();

        if (! $firstStage) {
            $this->addError('deal_title', 'Tu empresa no tiene un pipeline configurado. Contacta a soporte.');

            return;
        }

        $this->contact->deals()->create([
            'team_id' => $this->contact->team_id,
            'pipeline_stage_id' => $firstStage->id,
            'title' => $this->deal_title,
            'value' => $this->deal_value ?: null,
        ]);

        $this->reset(['deal_title', 'deal_value', 'showDealForm']);
    }

    public function addActivity(): void
    {
        $this->validate();

        $this->contact->activities()->create([
            'team_id' => $this->contact->team_id,
            'user_id' => auth()->id(),
            'type' => $this->type,
            'notes' => $this->notes ?: null,
            'due_at' => $this->due_at ?: null,
        ]);

        $this->reset(['type', 'notes', 'due_at', 'showActivityForm']);
        $this->type = 'nota';
    }

    public function completeActivity(Activity $activity): void
    {
        $activity->update(['completed_at' => now()]);
    }

    public function suggestFollowup(): void
    {
        $this->suggesting = true;
        $this->suggestedMessage = null;
        $this->suggestionError = null;

        $employee = $this->contact->team->digitalEmployees()
            ->where('task_type', 'draft_followup_message')
            ->where('is_active', true)
            ->first();

        if (! $employee) {
            $this->suggestionError = 'No hay un Empleado Digital configurado para esta tarea.';
            $this->suggesting = false;

            return;
        }

        $task = $employee->tasks()->create([
            'team_id' => $this->contact->team_id,
            'triggered_by_user_id' => auth()->id(),
            'input_data' => ['contact_id' => $this->contact->id],
        ]);

        ExecuteDigitalEmployeeTask::dispatchSync($task);

        $task->refresh();

        if ($task->status === 'completed') {
            $this->suggestedMessage = $task->execution->response_received;
        } else {
            $this->suggestionError = $task->execution->error_message ?? 'No se pudo generar la sugerencia.';
        }

        $this->suggesting = false;
    }

    public function createProposal(): void
    {
        $this->validate([
            'proposal_title' => 'required|string|max:255',
            'proposal_brief' => 'nullable|string',
        ]);

        if (blank($this->proposal_brief)) {
            $proposal = $this->contact->proposals()->create([
                'team_id' => $this->contact->team_id,
                'title' => $this->proposal_title,
            ]);

            $this->redirectRoute('crm.proposals.show', $proposal);

            return;
        }

        $this->draftingProposal = true;
        $this->proposalError = null;

        $employee = $this->contact->team->digitalEmployees()
            ->where('task_type', 'draft_proposal')
            ->where('is_active', true)
            ->first();

        if (! $employee) {
            $this->proposalError = 'No hay un Empleado Digital configurado para redactar propuestas.';
            $this->draftingProposal = false;

            return;
        }

        $task = $employee->tasks()->create([
            'team_id' => $this->contact->team_id,
            'triggered_by_user_id' => auth()->id(),
            'input_data' => [
                'contact_id' => $this->contact->id,
                'title' => $this->proposal_title,
                'brief' => $this->proposal_brief,
            ],
        ]);

        ExecuteDigitalEmployeeTask::dispatchSync($task);

        $task->refresh();
        $this->draftingProposal = false;

        if ($task->status === 'completed') {
            $proposal = Proposal::where('team_id', $this->contact->team_id)
                ->where('contact_id', $this->contact->id)
                ->latest()
                ->first();

            $this->redirectRoute('crm.proposals.show', $proposal);

            return;
        }

        $this->proposalError = $task->execution->error_message ?? 'No se pudo generar la propuesta.';
    }

    public function render()
    {
        return view('livewire.crm.contact-show', [
            'activities' => $this->contact->activities()->latest('due_at')->get(),
            'deals' => $this->contact->deals()->with('stage')->latest()->get(),
            'proposals' => $this->contact->proposals()->latest()->get(),
            'automatedMessages' => $this->contact->automatedMessages()->latest()->get(),
        ]);
    }
}
