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
        'channel',
        'content',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function automatedMessages(): HasMany
    {
        return $this->hasMany(AutomatedMessage::class);
    }
}
