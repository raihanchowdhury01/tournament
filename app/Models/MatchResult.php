<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MatchResult extends Model
{
    protected $fillable = [
        'account_id',
        'tournament_id',
        'tournament_account_id',
        'tournament_title',
        'tournament_registration_id',
        'team_id',
        'team_account_id',
        'team_name',
        'placement',
        'placement_points',
        'total_kills',
        'kill_points',
        'total_points',
        'status',
        'submitted_by',
        'approved_by',
        'approved_at',
        'winner',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($result) {
            if (!$result->account_id) {
                $result->account_id = (string) Str::ulid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'account_id';
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function tournamentMatch()
    {
        return $this->belongsTo(
            TournamentMatch::class,
            'tournament_match_id'
        );
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(
            TournamentRegistration::class,
            'tournament_registration_id',
            'id'
        );
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function players(): HasMany
    {
        return $this->hasMany(
            MatchResultPlayer::class,
            'match_result_id'
        );
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(MatchResultImage::class);
    }

    public function fields()
    {
        return $this->hasMany(
            MatchResultField::class,
            'match_result_id'
        );
    }
}
