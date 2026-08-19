<?php

namespace App\Listeners;

use Laravel\Jetstream\Events\TeamCreated;

class CreateDefaultPipelineForTeam
{
    public function handle(TeamCreated $event): void
    {
        $pipeline = $event->team->pipelines()->create([
            'name' => 'Pipeline de Ventas',
        ]);

        $pipeline->stages()->createMany([
            ['name' => 'Nuevo', 'order' => 1],
            ['name' => 'Contactado', 'order' => 2],
            ['name' => 'Propuesta enviada', 'order' => 3],
            ['name' => 'Negociación', 'order' => 4],
            ['name' => 'Ganado', 'order' => 5, 'is_won' => true],
            ['name' => 'Perdido', 'order' => 6, 'is_lost' => true],
        ]);
    }
}
