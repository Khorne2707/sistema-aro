<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('message_templates', function (Blueprint $table) {
            $table->enum('target_status', ['nuevo_prospecto', 'sin_contestar', 'en_proceso_venta'])
                ->nullable()
                ->after('trigger');
            $table->unsignedSmallInteger('frequency_days')->nullable()->after('target_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('message_templates', function (Blueprint $table) {
            $table->dropColumn(['target_status', 'frequency_days']);
        });
    }
};
