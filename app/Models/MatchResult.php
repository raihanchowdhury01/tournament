<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchResult extends Model
{
    protected $fillable = [

        'tournament_match_id',
        'tournament_registration_id',

        'placement',

        'kills',

        'placement_points',

        'kill_points',

        'total_points',

        'evidence_path',

        'status',

        'entered_by',

        'submitted_at',

        'reviewed_by',

        'reviewed_at',

        'review_note',

    ];

    protected function casts(): array
    {
        return [

            'placement' => 'integer',

            'kills' => 'integer',

            'placement_points' => 'integer',

            'kill_points' => 'integer',

            'total_points' => 'integer',

            'submitted_at' => 'datetime',

            'reviewed_at' => 'datetime',

        ];
    }

    /**
     * Match relationship.
     */
    public function tournamentMatch(): BelongsTo
    {
        return $this->belongsTo(
            TournamentMatch::class,
            'tournament_match_id'
        );
    }

    /**
     * Team registration relationship.
     */
    public function tournamentRegistration(): BelongsTo
    {
        return $this->belongsTo(
            TournamentRegistration::class,
            'tournament_registration_id'
        );
    }

    /**
     * User who entered the result.
     */
    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'entered_by'
        );
    }

    /**
     * Admin who reviewed the result.
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }
}
