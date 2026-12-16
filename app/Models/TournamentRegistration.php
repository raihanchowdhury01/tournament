<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TournamentRegistration extends Model
{
    protected $fillable = [
        'tournament_id',
        'team_id',
        'registered_by',
        'reviewed_by',
        'status',
        'admin_note',
        'reviewed_at',
        'checked_in_at',
        'checked_in_by',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // match result
    public function matchResult(): HasOne
    {
        return $this->hasOne(
            MatchResult::class,
            'tournament_registration_id',
            'id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function players()
    {
        return $this->belongsToMany(
            User::class,
            'tournament_registration_players',
            'tournament_registration_id',
            'user_id'
        )
            ->withPivot('team_id')
            ->withTimestamps();
    }
}
