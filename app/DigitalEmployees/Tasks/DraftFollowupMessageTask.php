<?php

namespace App\DigitalEmployees\Tasks;

use App\DigitalEmployees\TaskHandler;
use App\Models\Contact;
use App\Models\DigitalEmployeeTask;

class DraftFollowupMessageTask implements TaskHandler
{
    public function buildPrompt(DigitalEmployeeTask $task): string
    {
        $contact = Contact::with(['company', 'activities' => fn ($q) => $q->latest()->limit(5)])
            ->findOrFail($task->input_data['contact_id']);

        $lines = [
            "Contacto: {$contact->name}",
            'Empresa: '.($contact->company?->name ?? 'Sin empresa'),
            'Origen: '.($contact->source ?? 'Desconocido'),
            '',
            'Historial de seguimientos recientes:',
        ];

        if ($contact->activities->isEmpty()) {
            $lines[] = '- Sin seguimientos registrados todavía.';
        } else {
            foreach ($contact->activities as $activity) {
                $lines[] = "- [{$activity->type}] ".($activity->notes ?? 'Sin notas').
                    ($activity->completed_at ? ' (completado)' : ' (pendiente)');
            }
        }

        $lines[] = '';
        $lines[] = 'Redacta un mensaje de seguimiento breve y natural (en español, tono profesional pero cercano) que el vendedor pueda enviar por WhatsApp a este contacto ahora mismo.';

        return implode("\n", $lines);
    }

    public function handleResponse(DigitalEmployeeTask $task, string $response): void
    {
        // El mensaje sugerido se muestra al usuario para que lo revise y lo envíe manualmente.
        // No se envía nada automáticamente al cliente.
    }
}
