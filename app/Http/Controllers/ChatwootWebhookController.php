<?php

namespace App\Http\Controllers;

use App\DigitalEmployees\Tasks\AutoReplyChatTask;
use App\Jobs\ExecuteDigitalEmployeeTask;
use App\Models\Contact;
use App\Models\InboxConversation;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class ChatwootWebhookController extends Controller
{
    public function handle(Request $request, Team $team): Response
    {
        $expectedSecret = config('services.chatwoot.webhook_secret');

        if (blank($expectedSecret) || ! hash_equals($expectedSecret, (string) $request->query('secret'))) {
            abort(HttpResponse::HTTP_FORBIDDEN);
        }

        $event = $request->input('event');

        if (! in_array($event, ['message_created', 'conversation_created', 'conversation_updated', 'conversation_status_changed'])) {
            return response()->noContent();
        }

        $conversationData = $request->input('event') === 'message_created'
            ? $request->input('conversation')
            : $request->all();

        $chatwootConversationId = $conversationData['id'] ?? null;

        if (! $chatwootConversationId) {
            return response()->noContent();
        }

        $sender = $conversationData['meta']['sender'] ?? [];
        $channel = $conversationData['meta']['channel'] ?? $conversationData['channel'] ?? null;
        $contact = $this->matchContact($team, $sender, $channel);
        $isIncomingMessage = $event === 'message_created' && $request->input('message_type') === 'incoming';
        $isOutgoingAgentMessage = $event === 'message_created'
            && $request->input('message_type') === 'outgoing'
            && ! $request->boolean('private');

        $conversation = InboxConversation::updateOrCreate(
            [
                'team_id' => $team->id,
                'chatwoot_conversation_id' => $chatwootConversationId,
            ],
            array_filter([
                'contact_id' => $contact?->id,
                'channel' => $channel,
                'contact_name' => $sender['name'] ?? null,
                'status' => $conversationData['status'] ?? 'open',
                'needs_reply' => $isIncomingMessage ? true : ($isOutgoingAgentMessage ? false : null),
                'last_message_preview' => $request->input('content'),
                'last_message_at' => now(),
            ], fn ($value) => $value !== null)
        );

        if ($isIncomingMessage || $isOutgoingAgentMessage) {
            $conversation->messages()->create([
                'team_id' => $team->id,
                'direction' => $isIncomingMessage ? 'incoming' : 'outgoing',
                'sender_type' => $isIncomingMessage ? 'contacto' : 'agente',
                'content' => $request->input('content'),
                'created_at' => now(),
            ]);
        }

        if ($isOutgoingAgentMessage && $contact && ! $contact->automation_paused_at) {
            $contact->update(['automation_paused_at' => now()]);
        }

        if ($isIncomingMessage && (! $contact || ! $contact->automation_paused_at)) {
            $this->maybeAutoReply($team, $conversation);
        }

        return response()->noContent();
    }

    protected function maybeAutoReply(Team $team, InboxConversation $conversation): void
    {
        $employee = $team->digitalEmployees()
            ->where('task_type', 'auto_reply_chat')
            ->where('is_active', true)
            ->first();

        if (! $employee) {
            return;
        }

        $task = $employee->tasks()->create([
            'team_id' => $team->id,
            'input_data' => ['inbox_conversation_id' => $conversation->id],
        ]);

        ExecuteDigitalEmployeeTask::dispatchSync($task);
        $task->refresh();

        if ($task->status !== 'completed') {
            return;
        }

        $reply = trim($task->execution->response_received);

        if ($reply === AutoReplyChatTask::ESCALATE_MARKER) {
            return;
        }

        $conversation->messages()->create([
            'team_id' => $team->id,
            'direction' => 'outgoing',
            'sender_type' => 'bot',
            'content' => $reply,
            'created_at' => now(),
        ]);

        $conversation->update([
            'needs_reply' => false,
            'last_message_preview' => $reply,
            'last_message_at' => now(),
        ]);
    }

    protected function matchContact(Team $team, array $sender, ?string $channel): ?Contact
    {
        $email = $sender['email'] ?? null;
        $phone = $sender['phone_number'] ?? null;
        $externalId = isset($sender['id']) ? (string) $sender['id'] : null;
        $name = $sender['name'] ?? null;

        if ($email || $phone) {
            $contact = Contact::where('team_id', $team->id)
                ->where(function ($query) use ($email, $phone) {
                    if ($email) {
                        $query->orWhere('email', $email);
                    }
                    if ($phone) {
                        $query->orWhere('phone', $phone);
                    }
                })
                ->first();

            if ($contact) {
                return $contact;
            }
        }

        if ($externalId) {
            $contact = Contact::where('team_id', $team->id)
                ->where('external_id', $externalId)
                ->first();

            if ($contact) {
                return $contact;
            }
        }

        if (! $email && ! $phone && ! $name) {
            return null;
        }

        // Sin eventos: este contacto ya inició la conversación por su cuenta, así que
        // no debe disparar las plantillas de bienvenida de "contact_created" (esas son
        // para leads que la empresa agrega manualmente, no para quien ya nos escribió).
        return Contact::withoutEvents(fn () => Contact::create([
            'team_id' => $team->id,
            'name' => $name ?: 'Contacto sin nombre',
            'email' => $email,
            'phone' => $phone,
            'external_id' => $externalId,
            'source' => $channel ?: 'Mensaje entrante',
        ]));
    }
}
