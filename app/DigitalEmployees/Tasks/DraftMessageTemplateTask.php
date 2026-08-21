<?php

namespace App\DigitalEmployees\Tasks;

use App\DigitalEmployees\TaskHandler;
use App\Models\DigitalEmployeeTask;

class DraftMessageTemplateTask implements TaskHandler
{
    public function buildPrompt(DigitalEmployeeTask $task): string
    {
        $lines = [
            'Objetivo del mensaje:',
            $task->input_data['brief'] ?? 'Sin objetivo adicional, usa tu criterio.',
            '',
            'Redacta un mensaje de WhatsApp corto y natural en español para este objetivo, listo para usarse como plantilla reutilizable.',
            'Usa {{nombre}} donde vaya el nombre del contacto, {{empresa}} donde vaya el nombre de su empresa y {{telefono}} donde vaya su teléfono, solo si tiene sentido en el mensaje.',
            'Responde únicamente con el texto del mensaje, sin explicaciones ni comillas.',
        ];

        return implode("\n", $lines);
    }

    public function handleResponse(DigitalEmployeeTask $task, string $response): void
    {
        // El borrador se muestra en el formulario para que el usuario lo revise antes de guardar la plantilla.
    }
}
