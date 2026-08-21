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
            ->where('task_type', 'draft_campaign_copy')
            ->pluck('team_id');

        $teamIds = DB::table('teams')->pluck('id')->diff($teamIdsWithHandler);

        $now = now();

        foreach ($teamIds as $teamId) {
            DB::table('digital_employees')->insert([
                'team_id' => $teamId,
                'name' => 'Redactor de Anuncios',
                'role_description' => 'Genera borradores de copy para campañas publicitarias.',
                'system_prompt' => 'Eres un experto en marketing digital y redacción publicitaria para negocios en México. Escribes en español, con copys de anuncio breves, persuasivos y orientados a conversión.',
                'task_type' => 'draft_campaign_copy',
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
        DB::table('digital_employees')->where('task_type', 'draft_campaign_copy')->delete();
    }
};
