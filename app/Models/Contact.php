<?php

namespace App\Models;

use App\Events\ContactCreated;
use App\Traits\BelongsToTeam;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Contact extends Model
{
    use BelongsToTeam;

    protected $fillable = [
        'team_id',
        'company_id',
        'owner_id',
        'name',
        'email',
        'phone',
        'source',
        'external_id',
        'follow_up_status',
        'automation_paused_at',
    ];

    protected function casts(): array
    {
        return [
            'automation_paused_at' => 'datetime',
        ];
    }

    protected $dispatchesEvents = [
        'created' => ContactCreated::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }

    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function automatedMessages(): HasMany
    {
        return $this->hasMany(AutomatedMessage::class);
    }
}
