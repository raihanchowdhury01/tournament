<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TournamentMatch extends Model
{
    protected $fillable = [
        'tournament_id',
        'created_by',
        'match_number',
        'round',
        'map_mode',
        'status',
        'scheduled_at',
        'started_at',
        'completed_at',
        'room_id',
        'room_password',
        'room_published_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'room_published_at' => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function registrations(): BelongsToMany
    {
        return $this->belongsToMany(
            TournamentRegistration::class,
            'match_registrations',
            'tournament_match_id',
            'tournament_registration_id'
        )->withTimestamps();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }



    public function gameMatches()
    {
        return $this->belongsToMany(
            TournamentMatch::class,
            'match_registrations',
            'tournament_registration_id',
            'tournament_match_id'
        )->withTimestamps();
    }

    // match result
    public function results(): HasMany
    {
        return $this->hasMany(
            MatchResult::class,
            'tournament_match_id'
        );
    }
}
