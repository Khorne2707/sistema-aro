<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\InboxConversation;
use App\Models\Team;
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

        $conversation = $request->input('event') === 'message_created'
            ? $request->input('conversation')
            : $request->all();

        $chatwootConversationId = $conversation['id'] ?? null;

        if (! $chatwootConversationId) {
            return response()->noContent();
        }

        $sender = $conversation['meta']['sender'] ?? [];
        $contact = $this->matchContact($team, $sender);
        $isIncomingMessage = $event === 'message_created' && $request->input('message_type') === 'incoming';
        $isOutgoingAgentMessage = $event === 'message_created'
            && $request->input('message_type') === 'outgoing'
            && ! $request->boolean('private');

        InboxConversation::updateOrCreate(
            [
                'team_id' => $team->id,
                'chatwoot_conversation_id' => $chatwootConversationId,
            ],
            array_filter([
                'contact_id' => $contact?->id,
                'channel' => $conversation['meta']['channel'] ?? $conversation['channel'] ?? null,
                'contact_name' => $sender['name'] ?? null,
                'status' => $conversation['status'] ?? 'open',
                'needs_reply' => $isIncomingMessage ? true : ($isOutgoingAgentMessage ? false : null),
                'last_message_preview' => $request->input('content'),
                'last_message_at' => now(),
            ], fn ($value) => $value !== null)
        );

        if ($isOutgoingAgentMessage && $contact && ! $contact->automation_paused_at) {
            $contact->update(['automation_paused_at' => now()]);
        }

        return response()->noContent();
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
