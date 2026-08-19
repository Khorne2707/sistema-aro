<?php

namespace App\Listeners;

use Laravel\Jetstream\Events\TeamCreated;

class CreateDefaultDigitalEmployeeForTeam
{
    public function handle(TeamCreated $event): void
    {
        $event->team->digitalEmployees()->createMany([
            [
                'name' => 'Asistente de Seguimiento',
                'role_description' => 'Redacta mensajes de seguimiento para tus contactos.',
                'system_prompt' => 'Eres un asistente de ventas experto en seguimiento a prospectos para negocios en México. Redactas mensajes breves, cálidos y profesionales en español, listos para enviar por WhatsApp.',
                'task_type' => 'draft_followup_message',
            ],
            [
                'name' => 'Redactor de Propuestas',
                'role_description' => 'Genera borradores de propuestas comerciales.',
                'system_prompt' => 'Eres un consultor experto en redactar propuestas comerciales de automatización e inteligencia artificial para negocios en México. Escribes en español, de forma clara, concreta y persuasiva.',
                'task_type' => 'draft_proposal',
            ],
        ]);
    }
}
