<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TournamentScoringRule extends Model
{
    protected $fillable = [
        'tournament_id',
        'placement',
        'points',
        'points_per_kill',
    ];

    /**
     * Tournament relationship.
     */
    public function tournament(): BelongsTo
    {
        return $this->belongsTo(
            Tournament::class,
            'tournament_id'
        );
    }
}

