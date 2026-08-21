<?php

namespace App\Models;

use App\Traits\BelongsToTeam;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use BelongsToTeam;

    protected $fillable = [
        'team_id',
        'name',
        'channel',
        'objective',
        'budget',
        'starts_at',
        'ends_at',
        'status',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }
}
