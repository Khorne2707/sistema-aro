<?php

namespace App\Models;

use App\Traits\BelongsToTeam;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DigitalEmployeeTask extends Model
{
    use BelongsToTeam;

    protected $fillable = [
        'team_id',
        'digital_employee_id',
        'triggered_by_user_id',
        'input_data',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'input_data' => 'array',
        ];
    }

    public function digitalEmployee(): BelongsTo
    {
        return $this->belongsTo(DigitalEmployee::class);
    }

    public function execution(): HasOne
    {
        return $this->hasOne(DigitalEmployeeExecution::class);
    }

    public function triggeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by_user_id');
    }
}
