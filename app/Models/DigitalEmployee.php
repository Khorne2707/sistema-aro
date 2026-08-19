<?php

namespace App\Models;

use App\Traits\BelongsToTeam;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DigitalEmployee extends Model
{
    use BelongsToTeam;

    protected $fillable = [
        'team_id',
        'name',
        'role_description',
        'system_prompt',
        'task_type',
        'model',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(DigitalEmployeeTask::class);
    }
}
