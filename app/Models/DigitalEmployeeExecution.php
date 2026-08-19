<?php

namespace App\Models;

use App\Traits\BelongsToTeam;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalEmployeeExecution extends Model
{
    use BelongsToTeam;

    protected $fillable = [
        'team_id',
        'digital_employee_task_id',
        'prompt_sent',
        'response_received',
        'input_tokens',
        'output_tokens',
        'duration_ms',
        'error_message',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(DigitalEmployeeTask::class, 'digital_employee_task_id');
    }
}
