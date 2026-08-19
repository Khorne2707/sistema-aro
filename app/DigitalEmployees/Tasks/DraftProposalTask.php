<?php

namespace App\DigitalEmployees\Tasks;

use App\DigitalEmployees\TaskHandler;
use App\Models\Contact;
use App\Models\DigitalEmployeeTask;
use App\Models\Proposal;

class DraftProposalTask implements TaskHandler
{
    public function buildPrompt(DigitalEmployeeTask $task): string
    {
        $contact = Contact::with('company')->findOrFail($task->input_data['contact_id']);
        $deal = $task->input_data['deal_id'] ?? null
            ? $contact->deals()->find($task->input_data['deal_id'])
            : null;

        $lines = [
            "Cliente: {$contact->name}",
            'Empresa: '.($contact->company?->name ?? 'Sin empresa'),
            'Giro: '.($contact->company?->industry ?? 'Desconocido'),
        ];

        if ($deal) {
            $lines[] = "Negocio relacionado: {$deal->title}".($deal->value ? " (valor estimado \${$deal->value} MXN)" : '');
        }

        $lines[] = '';
        $lines[] = 'Brief del vendedor sobre lo que se necesita proponer:';
        $lines[] = $task->input_data['brief'] ?? 'Sin brief adicional, usa tu criterio con la información disponible.';
        $lines[] = '';
        $lines[] = 'Redacta una propuesta comercial completa en español con estas secciones: Introducción, Diagnóstico, Propuesta de Solución, Alcance, Inversión, Siguientes Pasos. Sé concreto y profesional.';

        return implode("\n", $lines);
    }

    public function handleResponse(DigitalEmployeeTask $task, string $response): void
    {
        Proposal::create([
            'team_id' => $task->team_id,
            'contact_id' => $task->input_data['contact_id'],
            'deal_id' => $task->input_data['deal_id'] ?? null,
            'title' => $task->input_data['title'] ?? 'Propuesta generada con IA',
            'content' => $response,
            'status' => 'draft',
        ]);
    }
}
