<?php

namespace App\Http\Controllers;

use App\DigitalEmployees\Tasks\AutoReplyChatTask;
use App\Jobs\ExecuteDigitalEmployeeTask;
use App\Models\Contact;
use App\Models\InboxConversation;
use App\Models\InboxMessage;
use App\Models\Team;
use App\Services\WhatsAppMessageService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ChatwootWebhookController extends Controller
{
    public function handle(Request $request, Team $team): Response
    {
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
        $contact = $this->matchContact($team, $sender);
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
                'channel' => $conversationData['meta']['channel'] ?? $conversationData['channel'] ?? null,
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

        if ($reply === AutoReplyChatTask::ESCALATE_MARKER || $conversation->contact === null) {
            return;
        }

        $result = app(WhatsAppMessageService::class)->sendText($conversation->contact, $reply);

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

    protected function matchContact(Team $team, array $sender): ?Contact
    {
        $email = $sender['email'] ?? null;
        $phone = $sender['phone_number'] ?? null;

        if (! $email && ! $phone) {
            return null;
        }

        return Contact::where('team_id', $team->id)
            ->where(function ($query) use ($email, $phone) {
                if ($email) {
                    $query->orWhere('email', $email);
                }
                if ($phone) {
                    $query->orWhere('phone', $phone);
                }
            })
            ->first();
    }
}
