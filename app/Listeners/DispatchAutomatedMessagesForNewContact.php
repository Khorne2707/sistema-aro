<?php

namespace App\Listeners;

use App\Events\ContactCreated;
use App\Jobs\SendAutomatedMessage;
use App\Models\MessageTemplate;
use App\Services\MessageAutomationService;

class DispatchAutomatedMessagesForNewContact
{
    public function handle(ContactCreated $event): void
    {
        $templates = MessageTemplate::where('team_id', $event->contact->team_id)
            ->where('trigger', 'contact_created')
            ->where('channel', 'text')
            ->where('is_active', true)
            ->get();

        foreach ($templates as $template) {
            SendAutomatedMessage::dispatchSync($event->contact, $template);
        }

        app(MessageAutomationService::class)->maybeSendForStatusChange($event->contact);
    }
}
