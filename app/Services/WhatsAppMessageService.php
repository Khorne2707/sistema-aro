<?php

namespace App\Services;

use App\Models\Contact;

class WhatsAppMessageService
{
    /**
     * @return array{status: string, error: ?string}
     */
    public function sendText(Contact $contact, string $message): array
    {
        if (blank($contact->phone)) {
            return ['status' => 'fallido', 'error' => 'El contacto no tiene un teléfono/WhatsApp registrado.'];
        }

        if (! $this->channelReady($contact)) {
            return ['status' => 'simulado', 'error' => null];
        }

        return ['status' => 'simulado', 'error' => null];
    }

    protected function channelReady(Contact $contact): bool
    {
        return filled(config('services.chatwoot.url'))
            && filled(config('services.chatwoot.platform_token'))
            && filled($contact->team->chatwoot_account_id);
    }
}
