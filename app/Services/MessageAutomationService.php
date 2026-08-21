<?php

namespace App\Services;

use App\Jobs\SendAutomatedMessage;
use App\Models\AutomatedMessage;
use App\Models\Contact;
use App\Models\MessageTemplate;

class MessageAutomationService
{
    /**
     * Sends every active "follow_up_status" template matching the contact's current
     * status, the first time that contact reaches it. Repeats (frequency_days) are
     * handled separately by the messages:dispatch-recurring scheduled command.
     */
    public function maybeSendForStatusChange(Contact $contact): void
    {
        if ($contact->automation_paused_at) {
            return;
        }

        $templates = MessageTemplate::where('team_id', $contact->team_id)
            ->where('trigger', 'follow_up_status')
            ->where('target_status', $contact->follow_up_status)
            ->where('channel', 'text')
            ->where('is_active', true)
            ->get();

        foreach ($templates as $template) {
            $alreadySent = AutomatedMessage::where('contact_id', $contact->id)
                ->where('message_template_id', $template->id)
                ->exists();

            if (! $alreadySent) {
                SendAutomatedMessage::dispatchSync($contact, $template);
            }
        }
    }

    /**
     * Re-sends "follow_up_status" templates whose frequency_days has elapsed.
     * Meant to run from a scheduled command; also called opportunistically on
     * page load (see CheckRecurringMessages middleware) while no real cron is
     * provisioned, so the feature still works without extra infrastructure.
     */
    public function dispatchDueRecurringMessages(?int $teamId = null): int
    {
        $templatesQuery = MessageTemplate::where('trigger', 'follow_up_status')
            ->where('channel', 'text')
            ->where('is_active', true)
            ->whereNotNull('frequency_days');

        if ($teamId) {
            $templatesQuery->where('team_id', $teamId);
        }

        $sent = 0;

        foreach ($templatesQuery->get() as $template) {
            $contacts = Contact::where('team_id', $template->team_id)
                ->where('follow_up_status', $template->target_status)
                ->whereNull('automation_paused_at')
                ->get();

            foreach ($contacts as $contact) {
                $lastSentAt = AutomatedMessage::where('contact_id', $contact->id)
                    ->where('message_template_id', $template->id)
                    ->latest()
                    ->value('created_at');

                if ($lastSentAt && $lastSentAt->diffInDays(now()) < $template->frequency_days) {
                    continue;
                }

                SendAutomatedMessage::dispatchSync($contact, $template);
                $sent++;
            }
        }

        return $sent;
    }
}
