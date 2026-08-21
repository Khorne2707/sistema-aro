<?php

namespace App\Console\Commands;

use App\Services\MessageAutomationService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('messages:dispatch-recurring')]
#[Description('Reenvía plantillas de mensajes cuya frecuencia (frequency_days) ya venció para contactos que siguen en el estado configurado.')]
class DispatchRecurringMessages extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(MessageAutomationService $automation): void
    {
        $sent = $automation->dispatchDueRecurringMessages();

        $this->info("Mensajes enviados: {$sent}");
    }
}
