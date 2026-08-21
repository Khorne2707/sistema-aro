<?php

namespace App\Jobs;

use App\Models\AutomatedMessage;
use App\Models\Contact;
use App\Models\MessageTemplate;
use App\Services\WhatsAppMessageService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendAutomatedMessage implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Contact $contact,
        public MessageTemplate $template,
    ) {
    }

    public function handle(WhatsAppMessageService $whatsapp): AutomatedMessage
    {
        $content = $this->render($this->template->content, $this->contact);

        $result = $whatsapp->sendText($this->contact, $content);

        return AutomatedMessage::create([
            'team_id' => $this->contact->team_id,
            'contact_id' => $this->contact->id,
            'message_template_id' => $this->template->id,
            'channel' => $this->template->channel,
            'rendered_content' => $content,
            'status' => $result['status'],
            'error' => $result['error'],
            'sent_at' => $result['status'] === 'enviado' ? now() : null,
        ]);
    }

    protected function render(string $content, Contact $contact): string
    {
        return str_replace(
            ['{{nombre}}', '{{telefono}}', '{{empresa}}'],
            [$contact->name, $contact->phone ?? '', $contact->company?->name ?? ''],
            $content,
        );
    }
}
