<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $teamIdsWithHandler = DB::table('digital_employees')
            ->where('task_type', 'draft_message_template')
            ->pluck('team_id');

        $teamIds = DB::table('teams')->pluck('id')->diff($teamIdsWithHandler);

        $now = now();

        foreach ($teamIds as $teamId) {
            DB::table('digital_employees')->insert([
                'team_id' => $teamId,
                'name' => 'Redactor de Plantillas',
                'role_description' => 'Genera borradores de mensajes automáticos de WhatsApp.',
                'system_prompt' => 'Eres un asistente experto en redactar mensajes cortos de WhatsApp para negocios en México. Escribes en español, de forma natural, cálida y profesional, usando los marcadores {{nombre}}, {{telefono}} y {{empresa}} donde corresponda.',
                'task_type' => 'draft_message_template',
                'model' => 'claude-sonnet-4-5',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('digital_employees')->where('task_type', 'draft_message_template')->delete();
    }
};
