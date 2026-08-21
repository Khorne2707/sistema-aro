<?php

namespace App\Models;

use App\Traits\BelongsToTeam;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MessageTemplate extends Model
{
    use BelongsToTeam;

    protected $fillable = [
        'team_id',
        'name',
        'trigger',
        'target_status',
        'frequency_days',
        'channel',
        'content',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'frequency_days' => 'integer',
        ];
    }

    public function automatedMessages(): HasMany
    {
        return $this->hasMany(AutomatedMessage::class);
    }
}
