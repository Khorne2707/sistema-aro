<?php

namespace App\Listeners;

use Laravel\Jetstream\Events\TeamCreated;

class CreateDefaultDigitalEmployeeForTeam
{
    public function handle(TeamCreated $event): void
    {
        $event->team->digitalEmployees()->createMany([
            [
                'name' => 'Redactor de Plantillas',
                'role_description' => 'Genera borradores de mensajes automáticos de WhatsApp.',
                'system_prompt' => 'Eres un asistente experto en redactar mensajes cortos de WhatsApp para negocios en México. Escribes en español, de forma natural, cálida y profesional, usando los marcadores {{nombre}}, {{telefono}} y {{empresa}} donde corresponda.',
                'task_type' => 'draft_message_template',
            ],
            [
                'name' => 'Redactor de Propuestas',
                'role_description' => 'Genera borradores de propuestas comerciales.',
                'system_prompt' => 'Eres un consultor experto en redactar propuestas comerciales de automatización e inteligencia artificial para negocios en México. Escribes en español, de forma clara, concreta y persuasiva.',
                'task_type' => 'draft_proposal',
            ],
            [
                'name' => 'Redactor de Anuncios',
                'role_description' => 'Genera borradores de copy para campañas publicitarias.',
                'system_prompt' => 'Eres un experto en marketing digital y redacción publicitaria para negocios en México. Escribes en español, con copys de anuncio breves, persuasivos y orientados a conversión.',
                'task_type' => 'draft_campaign_copy',
            ],
            [
                'name' => 'Chatbot Automático',
                'role_description' => 'Responde automáticamente los mensajes de WhatsApp cuando puede, y avisa a un humano cuando no.',
                'system_prompt' => 'Eres el chatbot de atención al cliente de un negocio en México. Respondes en español, imitando el tono y estilo real con el que la empresa le contesta a sus clientes (se te dan ejemplos reales). Eres breve, claro y natural, como si fueras parte del equipo.',
                'task_type' => 'auto_reply_chat',
                'is_active' => false,
            ],
        ]);
    }
}
