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
            ->where('task_type', 'auto_reply_chat')
            ->pluck('team_id');

        $teamIds = DB::table('teams')->pluck('id')->diff($teamIdsWithHandler);

        $now = now();

        foreach ($teamIds as $teamId) {
            DB::table('digital_employees')->insert([
                'team_id' => $teamId,
                'name' => 'Chatbot Automático',
                'role_description' => 'Responde automáticamente los mensajes de WhatsApp cuando puede, y avisa a un humano cuando no.',
                'system_prompt' => 'Eres el chatbot de atención al cliente de un negocio en México. Respondes en español, imitando el tono y estilo real con el que la empresa le contesta a sus clientes (se te dan ejemplos reales). Eres breve, claro y natural, como si fueras parte del equipo.',
                'task_type' => 'auto_reply_chat',
                'model' => 'claude-sonnet-4-5',
                'is_active' => false,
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
        DB::table('digital_employees')->where('task_type', 'auto_reply_chat')->delete();
    }
};
