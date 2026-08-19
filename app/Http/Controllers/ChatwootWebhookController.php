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

        InboxConversation::updateOrCreate(
            [
                'team_id' => $team->id,
                'chatwoot_conversation_id' => $chatwootConversationId,
            ],
            [
                'contact_id' => $contact?->id,
                'channel' => $conversation['meta']['channel'] ?? $conversation['channel'] ?? null,
                'contact_name' => $sender['name'] ?? null,
                'status' => $conversation['status'] ?? 'open',
                'last_message_preview' => $request->input('content'),
                'last_message_at' => now(),
            ]
        );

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
