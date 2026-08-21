<?php

namespace App\DigitalEmployees\Tasks;

use App\DigitalEmployees\TaskHandler;
use App\Models\DigitalEmployeeTask;
use App\Models\InboxConversation;
use App\Models\InboxMessage;

class AutoReplyChatTask implements TaskHandler
{
    public const ESCALATE_MARKER = 'NECESITA_HUMANO';

    public function buildPrompt(DigitalEmployeeTask $task): string
    {
        $conversation = InboxConversation::findOrFail($task->input_data['inbox_conversation_id']);

        $styleExamples = InboxMessage::where('team_id', $task->team_id)
            ->where('sender_type', 'agente')
            ->where('direction', 'outgoing')
            ->latest('created_at')
            ->limit(5)
            ->pluck('content')
            ->filter()
            ->reverse();

        $history = $conversation->messages()
            ->latest('created_at')
            ->limit(10)
            ->get()
            ->reverse();

        $lines = [];

        if ($styleExamples->isNotEmpty()) {
            $lines[] = 'Ejemplos reales de cómo responde esta empresa a sus clientes (imita este tono y estilo):';
            foreach ($styleExamples as $example) {
                $lines[] = "- \"{$example}\"";
            }
            $lines[] = '';
        }

        $lines[] = 'Conversación con el cliente (más reciente al final):';
        foreach ($history as $message) {
            $who = $message->sender_type === 'contacto' ? 'Cliente' : ($message->sender_type === 'bot' ? 'Bot' : 'Agente');
            $lines[] = "{$who}: {$message->content}";
        }

        $lines[] = '';
        $lines[] = "Responde al último mensaje del cliente, en español, breve y natural, en el mismo tono de los ejemplos.";
        $lines[] = "Si la pregunta requiere datos específicos que no tienes, una negociación, una queja, o cualquier cosa que un humano del equipo debería decidir, responde ÚNICAMENTE con el texto exacto: ".self::ESCALATE_MARKER;

        return implode("\n", $lines);
    }

    public function handleResponse(DigitalEmployeeTask $task, string $response): void
    {
        // La decisión de enviar la respuesta o escalar a un humano la toma quien
        // dispatchea esta tarea (ChatwootWebhookController), leyendo la ejecución.
    }
}
