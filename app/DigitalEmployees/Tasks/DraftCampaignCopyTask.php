<?php

namespace App\DigitalEmployees\Tasks;

use App\DigitalEmployees\TaskHandler;
use App\Models\DigitalEmployeeTask;

class DraftCampaignCopyTask implements TaskHandler
{
    public function buildPrompt(DigitalEmployeeTask $task): string
    {
        $lines = [
            'Canal: '.($task->input_data['channel'] ?? 'Sin especificar'),
            'Objetivo de la campaña: '.($task->input_data['objective'] ?? 'Sin especificar'),
            '',
            'Brief:',
            $task->input_data['brief'] ?? 'Sin brief adicional, usa tu criterio.',
            '',
            'Redacta el copy de un anuncio para esta campaña en español: un título corto llamativo y un cuerpo breve orientado a conversión. Responde únicamente con el copy, sin explicaciones.',
        ];

        return implode("\n", $lines);
    }

    public function handleResponse(DigitalEmployeeTask $task, string $response): void
    {
        // El borrador se muestra en el formulario para que el usuario lo revise antes de guardar la campaña.
    }
}
